<?php
/**
 * DEXPAY Webhook Controller
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */

class DexPayWebhookModuleFrontController extends ModuleFrontController
{
    /**
     * Disable SSL requirement for webhooks
     */
    public $ssl = false;

    /**
     * Disable display
     */
    public $display_column_left = false;
    public $display_column_right = false;
    public $display_header = false;
    public $display_footer = false;

    /**
     * Process webhook
     */
    public function postProcess()
    {
        // Get raw payload
        $payload = file_get_contents('php://input');
        
        if (empty($payload)) {
            $this->respondError('Empty payload', 400);
            return;
        }

        // Decode payload
        $data = json_decode($payload, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->respondError('Invalid JSON payload', 400);
            return;
        }

        $this->module->log('Webhook received: ' . $payload, 'info');

        // Verify signature if secret is configured.
        // DexPay sends the HMAC in `X-Webhook-Signature`. We also look at the
        // legacy `X-DexPay-Signature` header for backwards compatibility.
        $webhookSecret = Configuration::get('DEXPAY_WEBHOOK_SECRET');
        if (!empty($webhookSecret)) {
            $signature = '';
            if (isset($_SERVER['HTTP_X_WEBHOOK_SIGNATURE'])) {
                $signature = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'];
            } elseif (isset($_SERVER['HTTP_X_DEXPAY_SIGNATURE'])) {
                $signature = $_SERVER['HTTP_X_DEXPAY_SIGNATURE'];
            }

            if (!DexPayAPI::verifyWebhookSignature($payload, $signature, $webhookSecret)) {
                $this->module->log('Invalid webhook signature', 'error');
                $this->respondError('Invalid signature', 401);
                return;
            }
        }

        // Get event type
        $eventType = isset($data['event']) ? $data['event'] : null;
        $eventData = isset($data['data']) ? $data['data'] : $data;

        if (empty($eventType)) {
            $this->respondError('Missing event type', 400);
            return;
        }

        // Handle event
        switch ($eventType) {
            case 'CHECKOUT_COMPLETED':
            case 'checkout.completed':
                $this->handleCheckoutCompleted($eventData);
                break;

            case 'CHECKOUT_FAILED':
            case 'checkout.failed':
                $this->handleCheckoutFailed($eventData);
                break;

            case 'CHECKOUT_CANCELLED':
            case 'checkout.cancelled':
                $this->handleCheckoutCancelled($eventData);
                break;

            case 'CHECKOUT_REFUNDED':
            case 'checkout.refunded':
                $this->handleCheckoutRefunded($eventData);
                break;

            default:
                $this->module->log('Unknown webhook event: ' . $eventType, 'warning');
                $this->respondSuccess(['message' => 'Event ignored']);
                return;
        }
    }

    /**
     * Handle checkout completed
     */
    private function handleCheckoutCompleted($data)
    {
        $reference = isset($data['reference']) ? $data['reference'] : null;
        
        if (empty($reference)) {
            $this->respondError('Missing reference', 400);
            return;
        }

        // Find order by reference
        $order = $this->findOrderByReference($reference);
        
        if (!$order) {
            $this->module->log('Order not found for reference: ' . $reference, 'error');
            $this->respondError('Order not found', 404);
            return;
        }

        // Update order status to paid
        $newStatus = Configuration::get('PS_OS_PAYMENT');
        
        if ($order->current_state != $newStatus) {
            $history = new OrderHistory();
            $history->id_order = $order->id;
            $history->changeIdOrderState($newStatus, $order, true);
            $history->addWithemail(true);

            $this->module->log('Order #' . $order->id . ' marked as paid', 'info');
        }

        // Update DEXPAY session
        $this->updateSessionStatus($reference, 'COMPLETED');

        // Update transaction ID
        if (isset($data['transaction_id'])) {
            $orderPayments = OrderPayment::getByOrderReference($order->reference);
            if ($orderPayments && isset($orderPayments[0])) {
                $orderPayments[0]->transaction_id = $data['transaction_id'];
                $orderPayments[0]->save();
            }
        }

        $this->respondSuccess(['message' => 'Order updated']);
    }

    /**
     * Handle checkout failed
     */
    private function handleCheckoutFailed($data)
    {
        $reference = isset($data['reference']) ? $data['reference'] : null;
        
        if (empty($reference)) {
            $this->respondError('Missing reference', 400);
            return;
        }

        $order = $this->findOrderByReference($reference);
        
        if (!$order) {
            $this->module->log('Order not found for reference: ' . $reference, 'error');
            $this->respondError('Order not found', 404);
            return;
        }

        // Update order status to payment error
        $newStatus = Configuration::get('PS_OS_ERROR');
        
        if ($order->current_state != $newStatus) {
            $history = new OrderHistory();
            $history->id_order = $order->id;
            $history->changeIdOrderState($newStatus, $order, true);
            $history->addWithemail(true);

            $this->module->log('Order #' . $order->id . ' marked as failed', 'info');
        }

        $this->updateSessionStatus($reference, 'FAILED');
        $this->respondSuccess(['message' => 'Order updated']);
    }

    /**
     * Handle checkout cancelled
     */
    private function handleCheckoutCancelled($data)
    {
        $reference = isset($data['reference']) ? $data['reference'] : null;
        
        if (empty($reference)) {
            $this->respondError('Missing reference', 400);
            return;
        }

        $order = $this->findOrderByReference($reference);
        
        if (!$order) {
            $this->module->log('Order not found for reference: ' . $reference, 'error');
            $this->respondError('Order not found', 404);
            return;
        }

        // Update order status to cancelled
        $newStatus = Configuration::get('PS_OS_CANCELED');
        
        if ($order->current_state != $newStatus) {
            $history = new OrderHistory();
            $history->id_order = $order->id;
            $history->changeIdOrderState($newStatus, $order, true);
            $history->addWithemail(true);

            $this->module->log('Order #' . $order->id . ' marked as cancelled', 'info');
        }

        $this->updateSessionStatus($reference, 'CANCELLED');
        $this->respondSuccess(['message' => 'Order updated']);
    }

    /**
     * Handle checkout refunded
     */
    private function handleCheckoutRefunded($data)
    {
        $reference = isset($data['reference']) ? $data['reference'] : null;
        
        if (empty($reference)) {
            $this->respondError('Missing reference', 400);
            return;
        }

        $order = $this->findOrderByReference($reference);
        
        if (!$order) {
            $this->module->log('Order not found for reference: ' . $reference, 'error');
            $this->respondError('Order not found', 404);
            return;
        }

        // Update order status to refunded
        $newStatus = Configuration::get('PS_OS_REFUND');
        
        if ($order->current_state != $newStatus) {
            $history = new OrderHistory();
            $history->id_order = $order->id;
            $history->changeIdOrderState($newStatus, $order, true);
            $history->addWithemail(true);

            $this->module->log('Order #' . $order->id . ' marked as refunded', 'info');
        }

        $this->updateSessionStatus($reference, 'REFUNDED');
        $this->respondSuccess(['message' => 'Order updated']);
    }

    /**
     * Find order by DEXPAY reference
     */
    private function findOrderByReference($reference)
    {
        // Try to find in dexpay_sessions table
        $result = Db::getInstance()->getRow(
            'SELECT id_order FROM ' . _DB_PREFIX_ . 'dexpay_sessions 
             WHERE reference = "' . pSQL($reference) . '"'
        );

        if ($result && isset($result['id_order'])) {
            return new Order((int) $result['id_order']);
        }

        // Fallback: parse reference to get cart ID (format: PS{cart_id}_{timestamp})
        if (preg_match('/^PS(\d+)_/', $reference, $matches)) {
            $cartId = (int) $matches[1];
            $orderId = Order::getIdByCartId($cartId);
            
            if ($orderId) {
                return new Order($orderId);
            }
        }

        return null;
    }

    /**
     * Update session status
     */
    private function updateSessionStatus($reference, $status)
    {
        Db::getInstance()->update('dexpay_sessions', [
            'status' => pSQL($status),
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'reference = "' . pSQL($reference) . '"');
    }

    /**
     * Send success response
     */
    private function respondSuccess($data)
    {
        header('Content-Type: application/json');
        http_response_code(200);
        echo json_encode(array_merge(['success' => true], $data));
        exit;
    }

    /**
     * Send error response
     */
    private function respondError($message, $code = 400)
    {
        header('Content-Type: application/json');
        http_response_code($code);
        echo json_encode([
            'success' => false,
            'error' => $message,
        ]);
        exit;
    }
}
