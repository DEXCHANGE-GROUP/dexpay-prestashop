<?php
/**
 * DEXPAY Payment Module for PrestaShop
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 * @version   1.0.0
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__FILE__) . '/classes/DexPayAPI.php';

class DexPay extends PaymentModule
{
    /**
     * Module configuration
     */
    const CONFIG_API_KEY = 'DEXPAY_API_KEY';
    const CONFIG_API_SECRET = 'DEXPAY_API_SECRET';
    const CONFIG_SANDBOX_API_KEY = 'DEXPAY_SANDBOX_API_KEY';
    const CONFIG_SANDBOX_API_SECRET = 'DEXPAY_SANDBOX_API_SECRET';
    const CONFIG_SANDBOX_MODE = 'DEXPAY_SANDBOX_MODE';
    const CONFIG_WEBHOOK_SECRET = 'DEXPAY_WEBHOOK_SECRET';
    const CONFIG_CLIENT_SUPPORT_FEE = 'DEXPAY_CLIENT_SUPPORT_FEE';
    const CONFIG_DEBUG_MODE = 'DEXPAY_DEBUG_MODE';

    /**
     * Supported currencies
     */
    const SUPPORTED_CURRENCIES = ['XOF', 'XAF', 'GNF'];

    /**
     * API URLs
     */
    const API_URL = 'https://api.dexpay.africa/api/v1';
    const SANDBOX_API_URL = 'https://api-sandbox.dexpay.africa/api/v1';

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->name = 'dexpay';
        $this->tab = 'payments_gateways';
        $this->version = '1.0.0';
        $this->author = 'DEXPAY';
        $this->need_instance = 1;
        $this->ps_versions_compliancy = [
            'min' => '1.7.0.0',
            'max' => _PS_VERSION_,
        ];
        $this->bootstrap = true;
        $this->currencies = true;
        $this->currencies_mode = 'checkbox';

        parent::__construct();

        $this->displayName = $this->l('DEXPAY - Mobile Money & Card Payments');
        $this->description = $this->l('Accept Mobile Money payments (Wave, Orange Money, MTN, Moov) and Card payments with DEXPAY.');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall DEXPAY?');

        if (!Configuration::get(self::CONFIG_API_KEY) && !Configuration::get(self::CONFIG_SANDBOX_MODE)) {
            $this->warning = $this->l('API credentials must be configured before using this module.');
        }
    }

    /**
     * Install module
     */
    public function install()
    {
        if (!parent::install()) {
            return false;
        }

        // Install database tables
        if (!$this->installDatabase()) {
            return false;
        }

        // Register hooks
        $hooks = [
            'paymentOptions',
            'paymentReturn',
            'displayAdminOrder',
            'actionOrderStatusUpdate',
        ];

        foreach ($hooks as $hook) {
            if (!$this->registerHook($hook)) {
                return false;
            }
        }

        // Create order states
        $this->createOrderStates();

        // Set default configuration
        Configuration::updateValue(self::CONFIG_SANDBOX_MODE, 1);
        Configuration::updateValue(self::CONFIG_CLIENT_SUPPORT_FEE, 0);
        Configuration::updateValue(self::CONFIG_DEBUG_MODE, 0);

        return true;
    }

    /**
     * Install database tables
     */
    private function installDatabase()
    {
        return include dirname(__FILE__) . '/sql/install.php';
    }

    /**
     * Uninstall module
     */
    public function uninstall()
    {
        // Uninstall database tables
        $this->uninstallDatabase();

        // Delete configuration
        $configs = [
            self::CONFIG_API_KEY,
            self::CONFIG_API_SECRET,
            self::CONFIG_SANDBOX_API_KEY,
            self::CONFIG_SANDBOX_API_SECRET,
            self::CONFIG_SANDBOX_MODE,
            self::CONFIG_WEBHOOK_SECRET,
            self::CONFIG_CLIENT_SUPPORT_FEE,
            self::CONFIG_DEBUG_MODE,
            'DEXPAY_OS_PENDING',
        ];

        foreach ($configs as $config) {
            Configuration::deleteByName($config);
        }

        return parent::uninstall();
    }

    /**
     * Uninstall database tables
     */
    private function uninstallDatabase()
    {
        return include dirname(__FILE__) . '/sql/uninstall.php';
    }

    /**
     * Create custom order states
     */
    private function createOrderStates()
    {
        // DEXPAY Pending state
        $stateExists = Db::getInstance()->getValue(
            'SELECT id_order_state FROM ' . _DB_PREFIX_ . 'order_state_lang 
             WHERE name = "DEXPAY - En attente de paiement"'
        );

        if (!$stateExists) {
            $orderState = new OrderState();
            $orderState->name = [];
            foreach (Language::getLanguages() as $lang) {
                if ($lang['iso_code'] === 'fr') {
                    $orderState->name[$lang['id_lang']] = 'DEXPAY - En attente de paiement';
                } else {
                    $orderState->name[$lang['id_lang']] = 'DEXPAY - Awaiting payment';
                }
            }
            $orderState->color = '#FF8C00';
            $orderState->hidden = false;
            $orderState->delivery = false;
            $orderState->logable = false;
            $orderState->invoice = false;
            $orderState->send_email = false;
            $orderState->module_name = $this->name;
            $orderState->add();

            Configuration::updateValue('DEXPAY_OS_PENDING', $orderState->id);
        }
    }

    /**
     * Module configuration page
     */
    public function getContent()
    {
        $output = '';

        // Handle form submission
        if (Tools::isSubmit('submitDexPayConfig')) {
            $this->postProcess();
            $output .= $this->displayConfirmation($this->l('Settings updated successfully.'));
        }

        // Display status
        $output .= $this->displayStatus();

        // Display configuration form
        $output .= $this->displayForm();

        return $output;
    }

    /**
     * Display module status
     */
    private function displayStatus()
    {
        $isSandbox = Configuration::get(self::CONFIG_SANDBOX_MODE);
        $apiKey = $isSandbox 
            ? Configuration::get(self::CONFIG_SANDBOX_API_KEY) 
            : Configuration::get(self::CONFIG_API_KEY);
        $apiSecret = $isSandbox 
            ? Configuration::get(self::CONFIG_SANDBOX_API_SECRET) 
            : Configuration::get(self::CONFIG_API_SECRET);

        $this->context->smarty->assign([
            'module_dir' => $this->_path,
            'is_sandbox' => $isSandbox,
            'api_configured' => !empty($apiKey) && !empty($apiSecret),
            'webhook_url' => $this->context->link->getModuleLink($this->name, 'webhook', [], true),
            'currency_supported' => in_array($this->context->currency->iso_code, self::SUPPORTED_CURRENCIES),
            'current_currency' => $this->context->currency->iso_code,
        ]);

        return $this->display(__FILE__, 'views/templates/admin/status.tpl');
    }

    /**
     * Display configuration form
     */
    private function displayForm()
    {
        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $helper->module = $this;
        $helper->default_form_language = $this->context->language->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG', 0);
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitDexPayConfig';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false)
            . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');

        $helper->tpl_vars = [
            'fields_value' => $this->getConfigFormValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id,
        ];

        return $helper->generateForm([$this->getConfigForm()]);
    }

    /**
     * Get configuration form structure
     */
    private function getConfigForm()
    {
        return [
            'form' => [
                'legend' => [
                    'title' => $this->l('DEXPAY Configuration'),
                    'icon' => 'icon-cogs',
                ],
                'input' => [
                    [
                        'type' => 'switch',
                        'label' => $this->l('Sandbox Mode'),
                        'name' => self::CONFIG_SANDBOX_MODE,
                        'is_bool' => true,
                        'desc' => $this->l('Enable sandbox mode for testing. No real charges will be made.'),
                        'values' => [
                            ['id' => 'active_on', 'value' => 1, 'label' => $this->l('Yes')],
                            ['id' => 'active_off', 'value' => 0, 'label' => $this->l('No')],
                        ],
                    ],
                    [
                        'type' => 'switch',
                        'label' => $this->l('Client Pays Fees'),
                        'name' => self::CONFIG_CLIENT_SUPPORT_FEE,
                        'is_bool' => true,
                        'desc' => $this->l('When enabled, transaction fees will be added to the customer total.'),
                        'values' => [
                            ['id' => 'fee_on', 'value' => 1, 'label' => $this->l('Yes')],
                            ['id' => 'fee_off', 'value' => 0, 'label' => $this->l('No')],
                        ],
                    ],
                    [
                        'col' => 4,
                        'type' => 'text',
                        'label' => $this->l('Production API Key'),
                        'name' => self::CONFIG_API_KEY,
                        'desc' => $this->l('Your production API Key (pk_live_xxx)'),
                    ],
                    [
                        'col' => 4,
                        'type' => 'password',
                        'label' => $this->l('Production API Secret'),
                        'name' => self::CONFIG_API_SECRET,
                        'desc' => $this->l('Your production API Secret (sk_live_xxx)'),
                    ],
                    [
                        'col' => 4,
                        'type' => 'text',
                        'label' => $this->l('Sandbox API Key'),
                        'name' => self::CONFIG_SANDBOX_API_KEY,
                        'desc' => $this->l('Your sandbox API Key (pk_test_xxx)'),
                    ],
                    [
                        'col' => 4,
                        'type' => 'password',
                        'label' => $this->l('Sandbox API Secret'),
                        'name' => self::CONFIG_SANDBOX_API_SECRET,
                        'desc' => $this->l('Your sandbox API Secret (sk_test_xxx)'),
                    ],
                    [
                        'col' => 4,
                        'type' => 'password',
                        'label' => $this->l('Webhook Secret'),
                        'name' => self::CONFIG_WEBHOOK_SECRET,
                        'desc' => $this->l('Secret for webhook signature verification'),
                    ],
                    [
                        'type' => 'switch',
                        'label' => $this->l('Debug Mode'),
                        'name' => self::CONFIG_DEBUG_MODE,
                        'is_bool' => true,
                        'desc' => $this->l('Enable debug logging. Logs are stored in /var/logs/'),
                        'values' => [
                            ['id' => 'debug_on', 'value' => 1, 'label' => $this->l('Yes')],
                            ['id' => 'debug_off', 'value' => 0, 'label' => $this->l('No')],
                        ],
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save'),
                ],
            ],
        ];
    }

    /**
     * Get configuration form values
     */
    private function getConfigFormValues()
    {
        return [
            self::CONFIG_SANDBOX_MODE => Configuration::get(self::CONFIG_SANDBOX_MODE),
            self::CONFIG_CLIENT_SUPPORT_FEE => Configuration::get(self::CONFIG_CLIENT_SUPPORT_FEE),
            self::CONFIG_API_KEY => Configuration::get(self::CONFIG_API_KEY),
            self::CONFIG_API_SECRET => Configuration::get(self::CONFIG_API_SECRET),
            self::CONFIG_SANDBOX_API_KEY => Configuration::get(self::CONFIG_SANDBOX_API_KEY),
            self::CONFIG_SANDBOX_API_SECRET => Configuration::get(self::CONFIG_SANDBOX_API_SECRET),
            self::CONFIG_WEBHOOK_SECRET => Configuration::get(self::CONFIG_WEBHOOK_SECRET),
            self::CONFIG_DEBUG_MODE => Configuration::get(self::CONFIG_DEBUG_MODE),
        ];
    }

    /**
     * Process form submission
     */
    private function postProcess()
    {
        $configs = [
            self::CONFIG_SANDBOX_MODE,
            self::CONFIG_CLIENT_SUPPORT_FEE,
            self::CONFIG_API_KEY,
            self::CONFIG_API_SECRET,
            self::CONFIG_SANDBOX_API_KEY,
            self::CONFIG_SANDBOX_API_SECRET,
            self::CONFIG_WEBHOOK_SECRET,
            self::CONFIG_DEBUG_MODE,
        ];

        foreach ($configs as $config) {
            Configuration::updateValue($config, Tools::getValue($config));
        }
    }

    /**
     * Hook: Payment options
     */
    public function hookPaymentOptions($params)
    {
        if (!$this->active) {
            return [];
        }

        // Check currency
        if (!in_array($this->context->currency->iso_code, self::SUPPORTED_CURRENCIES)) {
            return [];
        }

        // Check API credentials
        $isSandbox = Configuration::get(self::CONFIG_SANDBOX_MODE);
        $apiKey = $isSandbox 
            ? Configuration::get(self::CONFIG_SANDBOX_API_KEY) 
            : Configuration::get(self::CONFIG_API_KEY);
        $apiSecret = $isSandbox 
            ? Configuration::get(self::CONFIG_SANDBOX_API_SECRET) 
            : Configuration::get(self::CONFIG_API_SECRET);

        if (empty($apiKey) || empty($apiSecret)) {
            return [];
        }

        $paymentOption = new PrestaShop\PrestaShop\Core\Payment\PaymentOption();
        $paymentOption
            ->setModuleName($this->name)
            ->setCallToActionText($this->l('Pay with Mobile Money or Card'))
            ->setAction($this->context->link->getModuleLink($this->name, 'validation', [], true))
            ->setAdditionalInformation($this->fetch('module:dexpay/views/templates/front/payment.tpl'))
            ->setLogo(Media::getMediaPath(_PS_MODULE_DIR_ . $this->name . '/views/images/dexpay-logo.png'));

        return [$paymentOption];
    }

    /**
     * Hook: Payment return
     */
    public function hookPaymentReturn($params)
    {
        if (!$this->active) {
            return '';
        }

        $order = $params['order'];
        
        $this->context->smarty->assign([
            'order_reference' => $order->reference,
            'order_id' => $order->id,
            'total_paid' => Tools::displayPrice($order->total_paid, $this->context->currency),
            'status' => $order->getCurrentStateFull($this->context->language->id)['name'],
        ]);

        return $this->display(__FILE__, 'views/templates/hook/payment_return.tpl');
    }

    /**
     * Check if module is available for payment
     */
    public function checkCurrency($cart)
    {
        $currency = new Currency($cart->id_currency);
        return in_array($currency->iso_code, self::SUPPORTED_CURRENCIES);
    }

    /**
     * Get API client
     */
    public function getApi()
    {
        $isSandbox = Configuration::get(self::CONFIG_SANDBOX_MODE);
        $apiKey = $isSandbox 
            ? Configuration::get(self::CONFIG_SANDBOX_API_KEY) 
            : Configuration::get(self::CONFIG_API_KEY);
        $apiSecret = $isSandbox 
            ? Configuration::get(self::CONFIG_SANDBOX_API_SECRET) 
            : Configuration::get(self::CONFIG_API_SECRET);

        return new DexPayAPI($apiKey, $apiSecret, $isSandbox);
    }

    /**
     * Log message
     */
    public function log($message, $level = 'info')
    {
        if (!Configuration::get(self::CONFIG_DEBUG_MODE)) {
            return;
        }

        $logFile = _PS_ROOT_DIR_ . '/var/logs/dexpay.log';
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [$level] $message\n";
        
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}
