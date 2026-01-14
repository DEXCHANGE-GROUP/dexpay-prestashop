<?php
/**
 * DEXPAY Return Controller
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */

class DexPayReturnModuleFrontController extends ModuleFrontController
{
    /**
     * Process return
     */
    public function postProcess()
    {
        $status = Tools::getValue('status', 'unknown');
        
        // Get last order for customer
        $customer = $this->context->customer;
        $orders = Order::getCustomerOrders($customer->id, false, $this->context);
        
        if (empty($orders)) {
            Tools::redirect('index.php');
            return;
        }

        $lastOrder = new Order($orders[0]['id_order']);

        if ($status === 'success') {
            // Redirect to order confirmation
            Tools::redirect($this->context->link->getPageLink('order-confirmation', true, null, [
                'id_cart' => $lastOrder->id_cart,
                'id_module' => $this->module->id,
                'id_order' => $lastOrder->id,
                'key' => $customer->secure_key,
            ]));
        } else {
            // Redirect to order history with error message
            $this->context->cookie->dexpay_error = $this->module->l('Your payment was not completed. Please try again or choose another payment method.');
            Tools::redirect($this->context->link->getPageLink('order-history', true));
        }
    }
}
