<?php

namespace PBO\Marketplace;

require_once('./payment.php');
use PBO\Marketplace\payment;

class qris  extends payment{
    public function pay() {
        return "bayar via qris";
    }
}