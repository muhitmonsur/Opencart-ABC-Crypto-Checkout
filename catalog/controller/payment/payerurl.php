<?php

namespace Opencart\Catalog\Controller\Extension\Payerurl\Payment;

use \Opencart\System\Library\Extension\Payerurl as PayerurlCore;

require_once(DIR_OPENCART . 'extension/payerurl/config/payerurl.php');

class Payerurl extends \Opencart\System\Engine\Controller
{
    private $util = null;

    public function __construct($registry)
    {
        parent::__construct($registry);
        $this->util = new PayerurlCore\Payerurl\Util();
        $this->load->language('extension/payerurl/payment/payerurl');
        $this->load->model('checkout/order');
    }

    public function index(): string
    {
        if (!isset($this->session->data['payment_method'])) return '';
        if ($this->session->data['payment_method']['code'] != 'payerurl.payerurl') return '';

        $data['logged'] = $this->customer->isLogged();
        $data['language'] = $this->config->get('config_language');
        $data['subscription'] = $this->cart->hasSubscription();

        return $this->load->view('extension/payerurl/payment/payerurl', $data);
    }

    public function confirm()
    {
        $json = [];

        $this->load->model('localisation/order_status');

        $orderStatuses = $this->model_localisation_order_status->getOrderStatuses();
        $pendingStatus = array_reduce($orderStatuses, function ($carry, $item) {
            if (strtolower($item['name']) === 'pending') $carry = $item;
            return $carry;
        }, []);

        if (empty($pendingStatus)) $json['error'] = 'Unable to find order status';
        if (!isset($this->session->data['order_id'])) $json['error'] = $this->language->get('error_order');
        if (!isset($this->session->data['payment_method']) || $this->session->data['payment_method']['code'] != 'payerurl.payerurl') {
            $json['error'] = $this->language->get('error_payment_method');
        }

        if (!$json) {
            $this->model_checkout_order->addHistory($this->session->data['order_id'], $pendingStatus['order_status_id'], '', true);

            $reqData = $this->prepareReqData();
            $payerurl = new PayerurlCore\Payerurl\Payerurl();
            $res = $payerurl->setConfig($this->config)->setReqBody($reqData)->payment();
            if (!$res['error']) {
                $json['redirect'] = $res['redirect'];
            } else {
                $json['error'] = $res['message'];
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    private function prepareReqData()
    {
        $language = $this->config->get('config_language');
        $order = $this->model_checkout_order->getOrder($this->session->data['order_id']);
        $products = $this->model_checkout_order->getProducts($this->session->data['order_id']);

        $args = [
            'order_id' => $order['order_id'],
            'amount' => str_replace(',', '', number_format($order['total'], 3)),
            'currency' => strtolower($order['currency_code']),
            'billing_fname' => $this->util->sanitize_text($order['firstname']),
            'billing_lname' => $this->util->sanitize_text($order['lastname']),
            'billing_email' => $order['email'],
            'redirect_to' => $this->url->link('checkout/success', 'language=' . $language, true),
            'cancel_url' => $this->url->link('checkout/checkout', 'language=' . $language, true),
            'type' => 'oc',
            'notify_url' => $this->url->link('extension/payerurl/payment/payerurl.ipn', 'language=' . $language, true)
        ];

        $args['items'] = array_reduce($products, function ($carry, $item) {
            array_push($carry, [
                "name" => $this->util->sanitize_text($item['name']),
                'qty' => $item['quantity'],
                'price' => $item['total'],
            ]);
            return $carry;
        }, []);

        return $args;
    }

    public function ipn()
    {
        $json = [];
        $data = $this->extractResponseData();
        if (empty($data)) {
            $this->response->addHeader('HTTP/1.1 400 Bad request');
            goto response;
        }

        $payerurl = new PayerurlCore\Payerurl\Payerurl();
        list('status' => $status, 'message' => $message) = $payerurl->setConfig($this->config)->validateRes($data);

        if (!empty($status)) {
            $json = ['status' => $status, 'message' => $message];
            $this->response->addHeader('HTTP/1.1 400 Bad request');
            goto response;
        }

        $order = $this->model_checkout_order->getOrder($data['order_id']);
        if (empty($order)) {
            $json = ['status' => 2050, 'message' => 'Order not found'];
            $this->response->addHeader('HTTP/1.1 400 Bad request');
            goto response;
        }

        $comment = $this->comment($data);
        $this->model_checkout_order->addHistory($data['order_id'], $this->config->get('payment_payerurl_order_status_id'), $comment, true);
        $this->response->addHeader('HTTP/1.1 200 OK');
        $json = ['status' => 2040, 'message' => 'Order updated successfully'];

        response:
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    private function comment($data)
    {
        $api_hash_link = PAYERURL_TRXN_URL . "/" . $data['transaction_id'];
        $link = filter_var($api_hash_link, FILTER_SANITIZE_URL);
        $format_link = sprintf(
            '<a href="%s" target="_blank" rel="noopener">%s</a>',
            $link,
            $data['transaction_id']
        );

        return sprintf(
            'Txn. ID: %s<br/>Received Coin: %s %s<br/>
                    (%s %s)<br/>Time: %s UTC<br/>Note: %s',
            $format_link,
            $data['coin_rcv_amnt'],
            $data['coin_rcv_amnt_curr'],
            $data['confirm_rcv_amnt'],
            $data['confirm_rcv_amnt_curr'],
            $data['txn_time'],
            $data['note']
        );
    }

    private function extractResponseData()
    {
        return [
            'ext_transaction_id' => $this->getDataFromResponse('ext_transaction_id'),
            'transaction_id' => $this->getDataFromResponse('transaction_id'),
            'status_code' => filter_var($this->getDataFromResponse('status_code'), FILTER_VALIDATE_INT),
            'note' => $this->getDataFromResponse('note'),
            'confirm_rcv_amnt_curr' => strtoupper($this->getDataFromResponse('confirm_rcv_amnt_curr')),
            'confirm_rcv_amnt' => $this->getDataFromResponse('confirm_rcv_amnt', 0),
            'coin_rcv_amnt' => $this->getDataFromResponse('coin_rcv_amnt', 0),
            'coin_rcv_amnt_curr' => strtoupper($this->getDataFromResponse('coin_rcv_amnt_curr')),
            'txn_time' => $this->getDataFromResponse('txn_time'),
            'order_id' => $this->getDataFromResponse('order_id'),
        ];
    }

    private function getDataFromResponse($key, $default = '')
    {
        $data = $this->request->post;
        return isset($data[$key]) ? $this->util->sanitize_text($data[$key]) : $default;
    }
}
