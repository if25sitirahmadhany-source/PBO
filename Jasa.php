<?php

namespace PBO\Marketplace;

require_once('./PropertyConstan.php');
require_once('./payment.php');

use PBO\Marketplace\produk;
use PBO\Marketplace\paymentInterface;

class Jasa{
    use produk;
    public function payment(paymentInterface $payment) {
        return $payment->pay();
        

    }
}
