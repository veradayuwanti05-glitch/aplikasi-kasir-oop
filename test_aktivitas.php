<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/barang.php';
require_once __DIR__ . '/classes/Supplier.php';

$db = new Database();

$itemPertama = new Barang($db->conn);
$itemKedua = new Barang($db->conn);
$vendorSatu = new Supplier($db->conn);

$itemPertama->catatAktivitas("Cek stok rak depan");
$itemPertama->transaksiJual(1, 1);

$itemKedua->catatAktivitas("Periksa label harga barang kedua");

$vendorSatu->catatKiriman("PT Maju Jaya", 10);
$vendorSatu->catatKiriman("CV Berkah Jaya", 25);

echo "<h3>Riwayat Item Pertama</h3>";
foreach ($itemPertama->tampilkanRiwayatAktivitas() as $log) {
    echo htmlspecialchars($log) . "<br>";
}

echo "<h3>Riwayat Item Kedua</h3>";
foreach ($itemKedua->tampilkanRiwayatAktivitas() as $log) {
    echo htmlspecialchars($log) . "<br>";
}

echo "<h3>Riwayat Vendor Satu</h3>";
foreach ($vendorSatu->tampilkanRiwayatAktivitas() as $log) {
    echo htmlspecialchars($log) . "<br>";
}