<?php

namespace Pbo\Marketplace;

require_once __DIR__ . '/propertyconstant.php';
require_once __DIR__ . '/pembayaraninterface.php';

class ProdukFisik implements PembayaranInterface {

    use Produk;

    public function payment($tipe) {
        return match($tipe) {
            "transfer" => "Transfer Bank",
            "cod" => "Cash On Delivery",
            default => "Pembayaran hanya bisa Transfer Bank dan COD"
        };
    }
}
