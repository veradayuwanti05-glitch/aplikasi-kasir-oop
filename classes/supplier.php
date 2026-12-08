<?php

require_once __DIR__ . '/induk.php';
require_once __DIR__ . '/MencatatAktivitas.php';

class Supplier extends IndukData
{
    use MencatatAktivitas;

    private $koneksi;

    public function __construct($db)
    {
        $this->koneksi = $db;
    }

    public function tambahSupplier($namaSupplier, $kota)
    {
        $nama = $this->koneksi->real_escape_string(trim($namaSupplier));
        $asalKota = $this->koneksi->real_escape_string(trim($kota));

        $sql = "INSERT INTO supplier (nama_supplier, kota) VALUES ('$nama', '$asalKota')";
        $ok = $this->koneksi->query($sql);

        if ($ok) {
            $this->catatAktivitas("Tambah supplier '$nama' dari kota $asalKota");
        }

        return $ok;
    }

    public function catatKiriman($namaSupplier, $jumlahItem)
    {
        $jml = (int)$jumlahItem;
        $this->catatAktivitas("Penerimaan kiriman dari supplier '$namaSupplier' sebanyak $jml item");
    }
}