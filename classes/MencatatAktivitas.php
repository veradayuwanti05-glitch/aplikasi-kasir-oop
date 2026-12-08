<?php

trait MencatatAktivitas
{
    private $riwayatAktivitas = [];

    public function catatAktivitas($pesan)
    {
        $waktu = date('Y-m-d H:i:s');
        $this->riwayatAktivitas[] = "[" . $waktu . "] " . $pesan;
    }

    public function tampilkanRiwayatAktivitas()
    {
        return $this->riwayatAktivitas;
    }
}