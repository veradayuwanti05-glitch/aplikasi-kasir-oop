<?php

require_once __DIR__ . '/induk.php';
require_once __DIR__ . '/MencatatAktivitas.php';

class Barang extends IndukData
{
    use MencatatAktivitas;

    private $koneksi;

    public function __construct($db)
    {
        $this->koneksi = $db;
    }

    public function getKategori()
    {
        $q = $this->koneksi->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
        return $q->fetch_all(MYSQLI_ASSOC);
    }

    public function getSupplier()
    {
        $q = $this->koneksi->query("SELECT * FROM supplier ORDER BY nama_supplier ASC");
        return $q->fetch_all(MYSQLI_ASSOC);
    }

    public function ambilSemua()
    {
        $sql = "SELECT barang.*, kategori.nama_kategori, supplier.nama_supplier, supplier.kota
                FROM barang
                JOIN kategori ON barang.kategori_id = kategori.id
                JOIN supplier ON barang.supplier_id = supplier.id
                ORDER BY barang.id DESC";
        $q = $this->koneksi->query($sql);
        $data = [];

        while ($d = $q->fetch_assoc()) {
            $d['total_nilai'] = $this->hitungTotal($d['harga'], $d['stok']);
            $data[] = $d;
        }

        return $data;
    }

    public function ambilById($id)
    {
        $id = (int)$id;
        $q = $this->koneksi->query("SELECT * FROM barang WHERE id = $id");
        return $q->fetch_assoc();
    }

    public function simpan($kat_id, $sup_id, $nama, $harga, $stok)
    {
        $kat_id = (int)$kat_id;
        $sup_id = (int)$sup_id;
        $nama = $this->koneksi->real_escape_string($nama);
        $harga = (int)$harga;
        $stok = (int)$stok;

        $hasil = $this->koneksi->query("INSERT INTO barang (kategori_id, supplier_id, nama_barang, harga, stok) VALUES ($kat_id, $sup_id, '$nama', $harga, $stok)");
        if ($hasil) {
            $this->catatAktivitas("Simpan barang baru: $nama (stok $stok, harga $harga)");
        }
        return $hasil;
    }

    public function ubah($id, $kat_id, $sup_id, $nama, $harga, $stok)
    {
        $id = (int)$id;
        $kat_id = (int)$kat_id;
        $sup_id = (int)$sup_id;
        $nama = $this->koneksi->real_escape_string($nama);
        $harga = (int)$harga;
        $stok = (int)$stok;

        $hasil = $this->koneksi->query("UPDATE barang SET kategori_id=$kat_id, supplier_id=$sup_id, nama_barang='$nama', harga=$harga, stok=$stok WHERE id=$id");
        if ($hasil) {
            $this->catatAktivitas("Update barang ID $id menjadi $nama (stok $stok, harga $harga)");
        }
        return $hasil;
    }

    public function hapus($id)
    {
        $id = (int)$id;
        $hasil = $this->koneksi->query("DELETE FROM barang WHERE id = $id");
        if ($hasil) {
            $this->catatAktivitas("Hapus barang ID $id");
        }
        return $hasil;
    }

    public function transaksiJual($barangId, $qty)
    {
        $id = (int)$barangId;
        $jumlah = (int)$qty;

        if ($jumlah <= 0) {
            $this->catatAktivitas("Transaksi gagal: qty $jumlah tidak valid untuk barang ID $id");
            return ["ok" => false, "pesan" => "Jumlah beli harus lebih dari 0."];
        }

        $cek = $this->koneksi->query("SELECT nama_barang, stok FROM barang WHERE id = $id");
        $item = $cek ? $cek->fetch_assoc() : null;

        if (!$item) {
            $this->catatAktivitas("Transaksi gagal: barang ID $id tidak ketemu");
            return ["ok" => false, "pesan" => "Barang tidak ditemukan."];
        }

        if ($jumlah > (int)$item['stok']) {
            $this->catatAktivitas("Transaksi gagal: stok " . $item['nama_barang'] . " kurang (minta $jumlah, sisa " . $item['stok'] . ")");
            return ["ok" => false, "pesan" => "Stok " . $item['nama_barang'] . " tidak cukup (sisa: " . $item['stok'] . ")."];
        }

        $update = $this->koneksi->query("UPDATE barang SET stok = stok - $jumlah WHERE id = $id");
        if ($update) {
            $sisa = (int)$item['stok'] - $jumlah;
            $this->catatAktivitas("Jual " . $item['nama_barang'] . " sebanyak $jumlah (sisa stok $sisa)");
            return ["ok" => true, "pesan" => "Transaksi berhasil. Stok " . $item['nama_barang'] . " berkurang " . $jumlah . "."];
        }

        $this->catatAktivitas("Transaksi gagal saat update stok " . $item['nama_barang']);
        return ["ok" => false, "pesan" => "Gagal memproses transaksi."];
    }
}