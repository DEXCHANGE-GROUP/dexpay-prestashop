<?php
/**
 * DEXPAY Payment Validation Controller
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */

class DexPayValidationModuleFrontController extends ModuleFrontController
{
    /**
     * Process payment validation
     */
    public function postProcess()
    {
        // Check module is active
        if (!$this->module->active) {
            $this->errors[] = $this->module->l('This payment method is not available.');
            $this->redirectWithNotifications($this->context->link->getPageLink('order', true, null, ['step' => '3']));
            return;
        }

        // Get cart
        $cart = $this->context->cart;
        
        if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0) {
            Tools::redirect('index.php?controller=order&step=1');
            return;
        }

        // Check currency
        $currency = new Currency($cart->id_currency);
        if (!in_array($currency->iso_code, DexPayAPI::getSupportedCurrencies())) {
            $this->errors[] = $this->module->l('Currency not supported. Please use XOF, XAF, or GNF.');
            $this->redirectWithNotifications($this->context->link->getPageLink('order', true, null, ['step' => '3']));
            return;
        }

        // Get customer
        $customer = new Customer($cart->id_customer);
        if (!Validate::isLoadedObject($customer)) {
            Tools::redirect('index.php?controller=order&step=1');
            return;
        }

        // Get address for country
        $address = new Address($cart->id_address_delivery);
        $country = new Country($address->id_country);

        // Generate reference
        $reference = 'PS' . $cart->id . '_' . time();

        // Calculate total
        $total = (float) $cart->getOrderTotal(true, Cart::BOTH);

        // Build checkout session params
        $params = [
            'reference' => $reference,
            'item_name' => $this->getCartItemName($cart),
            'amount' => (int) $total, // XOF/XAF/GNF have no decimals
            'currency' => $currency->iso_code,
            'success_url' => $this->context->link->getModuleLink($this->module->name, 'return', ['status' => 'success'], true),
            'failure_url' => $this->context->link->getModuleLink($this->module->name, 'return', ['status' => 'failure'], true),
            'webhook_url' => $this->context->link->getModuleLink($this->module->name, 'webhook', [], true),
            'is_one_shot_payment' => true,
            'client_support_fee' => (bool) Configuration::get('DEXPAY_CLIENT_SUPPORT_FEE'),
            'metadata' => [
                'cart_id' => $cart->id,
                'customer_id' => $customer->id,
                'source' => 'prestashop',
                'module_version' => $this->module->version,
            ],
        ];

        // Create checkout session
        $api = $this->module->getApi();
        $response = $api->createCheckoutSession($params);

        if (!$response || (isset($response['success']) && $response['success'] === false)) {
            $errorMessage = isset($response['error']) ? $response['error'] : $this->module->l('Unable to create payment session.');
            $this->module->log('Error creating checkout session: ' . $errorMessage, 'error');
            $this->errors[] = $errorMessage;
            $this->redirectWithNotifications($this->context->link->getPageLink('order', true, null, ['step' => '3']));
            return;
        }

        // Get payment URL
        $paymentUrl = null;
        if (isset($response['data']['payment_url'])) {
            $paymentUrl = $response['data']['payment_url'];
        }

        // Handle sandbox payment URL
        $isSandbox = Configuration::get('DEXPAY_SANDBOX_MODE');
        if ($isSandbox && isset($response['data']['sandbox_payment_url'])) {
            $paymentUrl = $response['data']['sandbox_payment_url'];
        }

        if (empty($paymentUrl)) {
            $this->module->log('No payment URL in response', 'error');
            $this->errors[] = $this->module->l('Unable to get payment URL.');
            $this->redirectWithNotifications($this->context->link->getPageLink('order', true, null, ['step' => '3']));
            return;
        }

        // Create order with pending status
        $orderStateId = Configuration::get('DEXPAY_OS_PENDING');
        if (!$orderStateId) {
            $orderStateId = Configuration::get('PS_OS_PREPARATION');
        }

        $this->module->validateOrder(
            $cart->id,
            $orderStateId,
            $total,
            $this->module->displayName,
            null,
            [
                'transaction_id' => $reference,
            ],
            (int) $currency->id,
            false,
            $customer->secure_key
        );

        // Store DEXPAY data in order
        $orderId = $this->module->currentOrder;
        $this->storeDexPayData($orderId, $reference, $response['data']);

        $this->module->log('Order #' . $orderId . ' created with reference ' . $reference, 'info');

        // Redirect to DEXPAY checkout
        Tools::redirect($paymentUrl);
    }

    /**
     * Get cart item name
     */
    private function getCartItemName($cart)
    {
        $products = $cart->getProducts();
        $productCount = count($products);

        if ($productCount === 1) {
            return $products[0]['name'];
        }

        return sprintf($this->module->l('Order of %d items'), $productCount);
    }

    /**
     * Store DEXPAY data in order
     */
    private function storeDexPayData($orderId, $reference, $data)
    {
        $order = new Order($orderId);
        
        // Store in order payment
        $orderPayment = OrderPayment::getByOrderReference($order->reference);
        if ($orderPayment && isset($orderPayment[0])) {
            $orderPayment[0]->transaction_id = $reference;
            $orderPayment[0]->save();
        }

        // Store session data in database
        Db::getInstance()->insert('dexpay_sessions', [
            'id_order' => (int) $orderId,
            'reference' => pSQL($reference),
            'session_id' => pSQL(isset($data['id']) ? $data['id'] : ''),
            'payment_url' => pSQL(isset($data['payment_url']) ? $data['payment_url'] : ''),
            'status' => pSQL(isset($data['status']) ? $data['status'] : 'PENDING'),
            'sandbox' => (int) Configuration::get('DEXPAY_SANDBOX_MODE'),
            'created_at' => date('Y-m-d H:i:s'),
        ], false, true, Db::ON_DUPLICATE_KEY);
    }
}
