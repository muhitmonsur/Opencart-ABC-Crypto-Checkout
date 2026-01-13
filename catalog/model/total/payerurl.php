<?php

namespace Opencart\Catalog\Model\Extension\Payerurl\Total;

class Payerurl extends \Opencart\System\Engine\Model
{
    public function getTotal(&$totals, &$taxes, &$total)
    {
        if ($this->cart->getSubTotal() <= 0) return;
        if ((float)$this->config->get('total_payerurl_fee') <= 0) return;
        if (!isset($this->session->data['payment_method'])) return;
        if (strtolower($this->session->data['payment_method']['name']) != "payerurl") return;

        $this->load->language('extension/payerurl/total/payerurl');

        $fee = (float)$this->config->get('total_payerurl_fee');
        $feeTitle = $this->config->get('total_payerurl_fee_title');
        $feeType = $this->config->get('total_payerurl_fee_type');

        if ($feeType == "percentage") $fee = $total * ($fee / 100);

        $totals[] = [
            'extension' => 'payerurl',
            'code' => 'payerurl',
            'title' => $feeTitle,
            'value' => $fee,
            'sort_order' => (int)$this->config->get('total_payerurl_sort_order')
        ];

        $total += $fee;
    }
}
