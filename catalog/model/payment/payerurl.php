<?php

namespace Opencart\Catalog\Model\Extension\Payerurl\Payment;

class Payerurl extends \Opencart\System\Engine\Model
{
    public function getMethods(array $address): array
    {
        $this->load->language('extension/payerurl/payment/payerurl');

        $option_data['payerurl'] = [
            'code' => 'payerurl.payerurl',
            'name' => $this->config->get('payment_payerurl_title'),
            'description' => $this->config->get('payment_payerurl_description'),
        ];

        return [
            'code' => 'payerurl',
            'name' => $this->config->get('payment_payerurl_title'),
            'option' => $option_data,
            'sort_order' => $this->config->get('payment_credit_card_sort_order')
        ];
    }
}
