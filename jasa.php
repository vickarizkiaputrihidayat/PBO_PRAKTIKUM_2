<?php

namespace Pbo\Marketplace;

require_once __DIR__ . '/propertyconstant.php';
require_once __DIR__ . '/pembayaraninterface.php';

class Jasa implements PembayaranInterface {

    use Produk;

    public function payment($tipe) {
        return match($tipe) {
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "Hanya bisa pembayaran VA dan QRIS"
        };
    }
}
