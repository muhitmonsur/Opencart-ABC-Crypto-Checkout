<?php

namespace Opencart\System\Library\Extension\Payerurl\Payerurl;

use Opencart\System\Library\Log;

final class Util
{
    public function sanitize_text($str, $default = '')
    {
        $str = (string)$str;
        $str = strip_tags($str);
        $str = htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
        $str = stripslashes($str);
        $str = str_replace("<\n", "&lt;\n", $str);
        $str = preg_replace('/[\r\n\t ]+/', ' ', $str);
        $str = trim($str);

        $found = false;
        while (preg_match('/%[a-f0-9]{2}/i', $str, $match)) {
            $str = str_replace($match[0], '', $str);
            $found    = true;
        }

        if ($found) $str = trim(preg_replace('/ +/', ' ', $str));

        if (empty($str)) return $default;

        return $str;
    }

    public function log($data)
    {
        if (!empty($data) && !is_string($data)) $data = json_encode($data);
        $logger = $this->getLogger();
        $logger->write($data);
    }

    public function getLogger()
    {
        return new Log($this->logFileName());
    }

    private function logFileName()
    {
        $currentDate = new \DateTime();
        $weekStartDate = $currentDate->modify('this week')->format('Y-m-d');
        return sprintf('payerurl-%s.log', $weekStartDate);
    }
}
