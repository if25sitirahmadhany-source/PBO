<?php

namespace PBO\Marketplace;

interface paymentInterface {
    public function pay();
}

class payment implements paymentInterface {
    public function pay() {
        return "metode pembayaran";
    }
}