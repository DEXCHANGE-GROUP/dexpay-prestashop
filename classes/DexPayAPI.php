<?php
/**
 * DEXPAY API Client for PrestaShop
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class DexPayAPI
{
    /**
     * API Key
     */
    private $apiKey;

    /**
     * API Secret
     */
    private $apiSecret;

    /**
     * Sandbox mode
     */
    private $sandbox;

    /**
     * Base URL
     */
    private $baseUrl;

    /**
     * Constructor
     */
    public function __construct($apiKey, $apiSecret, $sandbox = false)
    {
        $this->apiKey = $apiKey;
        $this->apiSecret = $apiSecret;
        $this->sandbox = $sandbox;
        $this->baseUrl = $sandbox 
            ? 'https://api-sandbox.dexpay.africa/api/v1'
            : 'https://api.dexpay.africa/api/v1';
    }

    /**
     * Create checkout session
     *
     * @param array $data Session data
     * @return array|false
     */
    public function createCheckoutSession($data)
    {
        return $this->request('POST', '/checkout-sessions', $data);
    }

    /**
     * Get checkout session
     *
     * @param string $reference Session reference
     * @return array|false
     */
    public function getCheckoutSession($reference)
    {
        return $this->request('GET', '/checkout-sessions/reference/' . $reference);
    }

    /**
     * Get checkout session by ID
     *
     * @param string $id Session ID
     * @return array|false
     */
    public function getCheckoutSessionById($id)
    {
        return $this->request('GET', '/checkout-sessions/' . $id);
    }

    /**
     * Make HTTP request
     *
     * @param string $method HTTP method
     * @param string $endpoint API endpoint
     * @param array|null $data Request data
     * @return array|false
     */
    private function request($method, $endpoint, $data = null)
    {
        $url = $this->baseUrl . $endpoint;

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'x-api-key: ' . $this->apiKey,
            'x-api-secret: ' . $this->apiSecret,
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        } elseif ($method === 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            $this->logError('CURL Error: ' . $error);
            return false;
        }

        $decoded = json_decode($response, true);

        if ($httpCode >= 400) {
            $errorMessage = isset($decoded['message']) ? $decoded['message'] : 'Unknown error';
            $this->logError('API Error (' . $httpCode . '): ' . $errorMessage);
            return [
                'success' => false,
                'error' => $errorMessage,
                'status_code' => $httpCode,
            ];
        }

        return $decoded;
    }

    /**
     * Verify webhook signature
     *
     * @param string $payload Raw webhook payload
     * @param string $signature Webhook signature from header
     * @param string $secret Webhook secret
     * @return bool
     */
    public static function verifyWebhookSignature($payload, $signature, $secret)
    {
        $expectedSignature = hash_hmac('sha256', $payload, $secret);
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Get supported currencies
     *
     * @return array
     */
    public static function getSupportedCurrencies()
    {
        return ['XOF', 'XAF', 'GNF'];
    }

    /**
     * Get supported countries
     *
     * @return array
     */
    public static function getSupportedCountries()
    {
        return [
            'SN' => 'Senegal',
            'CI' => 'Ivory Coast',
            'ML' => 'Mali',
            'BF' => 'Burkina Faso',
            'BJ' => 'Benin',
            'TG' => 'Togo',
            'NE' => 'Niger',
            'GW' => 'Guinea-Bissau',
            'GN' => 'Guinea',
            'CM' => 'Cameroon',
            'GA' => 'Gabon',
            'CG' => 'Congo',
            'TD' => 'Chad',
            'CF' => 'Central African Republic',
            'GQ' => 'Equatorial Guinea',
        ];
    }

    /**
     * Get payment methods
     *
     * @return array
     */
    public static function getPaymentMethods()
    {
        $baseUrl = 'https://dexchange-s3.s3.eu-north-1.amazonaws.com/icons/';

        return [
            'card' => [
                'name' => 'Card',
                'icon' => $baseUrl . 'card.png',
            ],
            'wave' => [
                'name' => 'Wave',
                'icon' => $baseUrl . 'wave.png',
            ],
            'orange_money' => [
                'name' => 'Orange Money',
                'icon' => $baseUrl . 'om.png',
            ],
            'mtn_money' => [
                'name' => 'MTN Money',
                'icon' => $baseUrl . 'mtn.png',
            ],
            'moov_money' => [
                'name' => 'Moov Money',
                'icon' => $baseUrl . 'moov.png',
            ],
            'free_money' => [
                'name' => 'Free Money',
                'icon' => $baseUrl . 'fm.png',
            ],
            'wizall' => [
                'name' => 'Wizall',
                'icon' => $baseUrl . 'wizall.png',
            ],
        ];
    }

    /**
     * Log error
     *
     * @param string $message Error message
     */
    private function logError($message)
    {
        if (defined('_PS_ROOT_DIR_')) {
            $logFile = _PS_ROOT_DIR_ . '/var/logs/dexpay.log';
            $timestamp = date('Y-m-d H:i:s');
            file_put_contents($logFile, "[$timestamp] [error] $message\n", FILE_APPEND);
        }
    }
}
