<?php

require_once __DIR__ . '/jasa.php';
require_once __DIR__ . '/produkfisik.php';

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\ProdukFisik;

// Membuat objek jasa
$produk = new Jasa('P0001', 'Laptop', 10000000, 5);

echo "<h3>Data Produk Jasa</h3>";

echo "Produk: " . $produk->getNama() . "<br/>";
echo "Harga: Rp. " . $produk->getHarga() . "<br/>";
echo "Stok: " . $produk->getStok() . "<br/>";
echo "Pajak: " . $produk->pajak() . "%<br/>";
echo "Total Harga Setelah Pajak: Rp. " . $produk->total() . "<br/>";

// Mengubah harga
$produk->setHarga(9000000);

echo "Harga Baru: Rp. " . $produk->getHarga() . "<br/>";

// Membuat objek produk fisik
$produkfisik = new ProdukFisik('P0002', 'Mouse', 150000, 10);

// Penerapan polymorphism
echo "<h3>Polymorphism dan Interface</h3>";

$daftarpembayaran = [
    $produk,
    $produkfisik
];

foreach ($daftarpembayaran as $item) {

    echo "Produk: " . $item->getNama() . "<br/>";

    echo "Metode Pembayaran: ";

    echo $item->payment(
        $item instanceof Jasa ? 'qris' : 'transfer'
    );

    echo "<br/><br/>";
}

?>
