<?php

namespace PBO\Marketplace;

require_once('./payment.php');

use PBO\Marketplace\payment; 

class virtualAccount extends payment {
    public function pay(){
        return "bayar via va";
    }
}