<?php

namespace Opencart\Admin\Controller\Extension\Payerurl\Total;

class Payerurl extends \Opencart\System\Engine\Controller
{
    public function __construct($registry)
    {
        parent::__construct($registry);
        $this->load->language('extension/payerurl/total/payerurl');
    }

    public function index(): void
    {
        $this->document->setTitle($this->language->get('heading_title'));

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=total')
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/payerurl/total/payerurl', 'user_token=' . $this->session->data['user_token'])
        ];

        $data['save'] = $this->url->link('extension/payerurl/total/payerurl.save', 'user_token=' . $this->session->data['user_token']);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=total');

        $data['total_payerurl_fee_title'] = $this->config->get('total_payerurl_fee_title');
        $data['total_payerurl_fee_type'] = $this->config->get('total_payerurl_fee_type');
        $data['total_payerurl_fee'] = $this->config->get('total_payerurl_fee');
        $data['total_payerurl_status'] = $this->config->get('total_payerurl_status');
        $data['total_payerurl_sort_order'] = $this->config->get('total_payerurl_sort_order');

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/payerurl/total/payerurl', $data));
    }

    public function save(): void
    {
        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/payerurl/total/payerurl')) {
            $json['error'] = $this->language->get('error_permission');
        }

        if (!$json) {
            $this->load->model('setting/setting');
            $this->model_setting_setting->editSetting('total_payerurl', $this->request->post);
            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}
