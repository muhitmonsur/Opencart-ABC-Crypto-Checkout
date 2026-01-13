<?php

namespace Opencart\System\Library\Extension\Payerurl\Payerurl;

final class Payerurl
{
    private $util = null;
    private $logger = null;
    private $_http = null;
    private $_publicKey = null;
    private $_secretKey = null;
    private $_reqBody = [];

    public function __construct()
    {
        $this->_http = new \GuzzleHttp\Client();
        $this->util = new Util();
        $this->logger = $this->util->getLogger();
    }

    public function setConfig($config)
    {
        if (empty($config)) return $this;

        $this->setPublicKey($config);
        $this->setSecretKey($config);

        return $this;
    }

    private function setPublicKey($config)
    {
        $temp = $config->get('payment_payerurl_public_key');
        if (!empty($temp)) $this->_publicKey = $temp;
    }

    private function setSecretKey($config)
    {
        $temp = $config->get('payment_payerurl_secret_key');
        if (!empty($temp)) $this->_secretKey = $temp;
    }

    private function getRequestHeader($authStr)
    {
        return [
            'Content-Type' => 'application/x-www-form-urlencoded;charset=UTF-8',
            'Authorization' => sprintf('Bearer %s', $authStr),
        ];
    }

    public function setReqBody($data = [])
    {
        $this->_reqBody = $data;
        return $this;
    }

    private function getAuthStr($signature, $pubKey)
    {
        return base64_encode(sprintf('%s:%s', $pubKey, $signature));
    }

    private function generateSignature($input, $secret)
    {
        ksort($input);
        $input = array_map(function ($value) {
            return $value !== false && empty($value) ? null : $value;
        }, $input);
        $input = http_build_query($input);
        return hash_hmac('sha256', $input, $secret);
    }

    private function matchSignature($input, $signB)
    {
        $signA = $this->generateSignature($input, $this->_secretKey);
        return hash_equals($signA, $signB);
    }

    private function getAuthFromResponse($headers)
    {
        if (!array_key_exists('Authorization', $headers)) return false;

        try {
            $authStr = $headers['Authorization'];
            if (0 !== stripos($authStr, 'Bearer ')) return false;
            $authStr = str_replace('Bearer ', '', $authStr);
            $authStr = base64_decode($authStr);
            return explode(':', $authStr);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function payment()
    {
        $paymentUrl = PAYERURL_API_PAYMENT;
        $signature = $this->generateSignature($this->_reqBody, $this->_secretKey);
        $authStr = $this->getAuthStr($signature, $this->_publicKey);
        $headers = $this->getRequestHeader($authStr);

        try {
            if (!is_null($this->logger)) $this->logger->write(['form_params' => $this->_reqBody, 'headers' => $headers]);
            $response = $this->_http->post($paymentUrl, ['form_params' => $this->_reqBody, 'headers' => $headers]);
            $body = $response->getBody()->getContents();
            $body = json_decode($body, true);
            if (!is_null($this->logger)) $this->logger->write($body);
            if (!isset($body['redirectTO'])) throw new \Exception("error");
        } catch (\Exception $e) {
            return ['error' => 1, 'message' => $e->getMessage()];
        }

        return ['error' => 0, 'redirect' => $body['redirectTO']];
    }

    public function validateRes($data)
    {
        $headers = getallheaders();

        if (!is_null($this->logger)) $this->logger->write(['form_params' => $data, 'headers' => $headers]);

        if ($data['status_code'] === 20000) return ['status' => 20000, 'message' => 'Payment cancelled'];
        if (!isset($data['status_code']) || $data['status_code'] != 200) return ['status' => 2070, 'message' => 'Transaction not complete'];
        if (!isset($data['confirm_rcv_amnt']) || empty($data['confirm_rcv_amnt'])) return ['status' => 2070, 'message' => 'Transaction not complete'];
        if (!isset($data['coin_rcv_amnt']) || empty($data['coin_rcv_amnt'])) return ['status' => 2070, 'message' => 'Transaction not complete'];
        if (!isset($data['transaction_id']) || empty($data['transaction_id'])) return ['status' => 2050, 'message' => 'Transaction ID not found'];
        if (!isset($data['order_id']) || empty($data['order_id'])) return ['status' => 2050, 'message' => 'Order ID not found'];

        list($auth, $signature) = $this->getAuthFromResponse($headers);
        if (empty($auth)) $auth = '';
        if (!isset($signature)) $signature = '';

        if ($this->_publicKey != $auth) return ['status' => 2030, 'message' => 'Public key doesn\'t match'];
        if (!$this->matchSignature($data, $signature)) return ['status' => 2030, 'message' => 'Signature doesn\'t match'];

        return ['status' => 0, 'message' => ''];
    }

    public function testApiCreds($pubKey, $secretKey)
    {
        $args = [
            'test' => $pubKey
        ];
        $signature = $this->generateSignature($args, $secretKey);
        $authStr = $this->getAuthStr($signature, $pubKey);
        $headers = $this->getRequestHeader($authStr);
        $paymentUrl = PAYERURL_API_TEST;

        try {
            if (!is_null($this->logger)) $this->logger->write(['form_params' => $args, 'headers' => $headers]);
            $response = $this->_http->post($paymentUrl, ['form_params' => $args, 'headers' => $headers]);
            $body = $response->getBody()->getContents();
            $body = json_decode($body, true);
            if (!is_null($this->logger)) $this->logger->write($body);
            if ($body['code'] !== 2090) throw new \Exception("error");
        } catch (\Exception $e) {
            return ['error' => 1, 'message' => $e->getMessage()];
        }

        return ['error' => 0, 'message' => ''];
    }
}
