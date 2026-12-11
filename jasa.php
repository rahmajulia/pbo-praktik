<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use pbo\Marketplace\Produk;
use pbo\Marketplace\Payment;

class Jasa {

    use produk;

    public function payment(payment $payment) {

        return $payment->pay();

    }
}   