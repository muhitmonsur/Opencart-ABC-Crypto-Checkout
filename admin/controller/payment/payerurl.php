<?php

namespace Opencart\Admin\Controller\Extension\Payerurl\Payment;

use \Opencart\System\Library\Extension\Payerurl as PayerurlCore;

require_once(DIR_OPENCART . 'extension/payerurl/config/payerurl.php');

class Payerurl extends \Opencart\System\Engine\Controller
{
    public function __construct($registry)
    {
        parent::__construct($registry);
        $this->load->language('extension/payerurl/payment/payerurl');
    }

    public function index(): void
    {
        $this->document->addStyle('/extension/payerurl/admin/view/stylesheet/payerurl.css');
        $this->document->addScript('/extension/payerurl/admin/view/javascript/payerurl.js');

        $this->document->setTitle($this->language->get('heading_title'));

        $data['breadcrumbs'] = [];
        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
        ];
        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=payment')
        ];
        if (!isset($this->request->get['module_id'])) {
            $data['breadcrumbs'][] = [
                'text' => $this->language->get('heading_title'),
                'href' => $this->url->link('extension/payerurl/payment/payerurl', 'user_token=' . $this->session->data['user_token'])
            ];
        } else {
            $data['breadcrumbs'][] = [
                'text' => $this->language->get('heading_title'),
                'href' => $this->url->link('extension/payerurl/payment/payerurl', 'user_token=' . $this->session->data['user_token'] . '&module_id=' . $this->request->get['module_id'])
            ];
        }

        $data['test_cred'] = $this->url->link('extension/payerurl/payment/payerurl.test', 'user_token=' . $this->session->data['user_token']);
        $data['save'] = $this->url->link('extension/payerurl/payment/payerurl.save', 'user_token=' . $this->session->data['user_token']);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=payment');
        $data['register_url'] = PAYERURL_REG;

        $this->load->model('localisation/order_status');
        $data['order_statuses'] = $this->model_localisation_order_status->getOrderStatuses();

        $data['payment_payerurl_geo_zone_id'] = $this->config->get('payment_payerurl_geo_zone_id');
        $this->load->model('localisation/geo_zone');
        $data['geo_zones'] = $this->model_localisation_geo_zone->getGeoZones();

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $data['payment_payerurl_title'] = $this->config->get('payment_payerurl_title');
        $data['payment_payerurl_description'] = $this->config->get('payment_payerurl_description');
        $data['payment_payerurl_public_key'] = $this->config->get('payment_payerurl_public_key');
        $data['payment_payerurl_secret_key'] = $this->config->get('payment_payerurl_secret_key');
        $data['payment_payerurl_order_status_id'] = $this->config->get('payment_payerurl_order_status_id');
        $data['payment_payerurl_status'] = $this->config->get('payment_payerurl_status');
        $data['payment_payerurl_sort_order'] = $this->config->get('payment_payerurl_sort_order');
        $this->response->setOutput($this->load->view('extension/payerurl/payment/payerurl', $data));
    }

    public function save(): void
    {
        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/payerurl/payment/payerurl')) {
            $json['error']['warning'] = $this->language->get('error_permission');
        }
        if (!$json) {
            $this->load->model('setting/setting');
            $this->model_setting_setting->editSetting('payment_payerurl', $this->request->post);
            $json['success'] = $this->language->get('text_success');
        }
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function test()
    {
        $resBody = [];

        $this->response->addHeader('Content-Type: application/json');

        if (!$this->user->hasPermission('modify', 'extension/payerurl/payment/payerurl')) {
            $this->response->addHeader('HTTP/1.1 401 Unauthorized');
            goto response;
        }

        list('pub_key' => $pubKey, 'secret_key' => $secretKey) = $this->request->post;

        $payerurl = new PayerurlCore\Payerurl\Payerurl();
        list('error' => $error, 'message' => $message) = $payerurl->testApiCreds($pubKey, $secretKey);

        if (!empty($error)) {
            $resBody = [$error, $message];
            $this->response->addHeader('HTTP/1.1 404 Not Found');
        } else {
            $this->response->addHeader('HTTP/1.1 200 OK');
        }

        response:
        $this->response->setOutput(json_encode($resBody));
    }
}
