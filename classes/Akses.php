<?php

class Akses
{
    private $role;

    public function __construct($role)
    {
        $this->role = $role ?? 'guest';
    }

    public function getRole()
    {
        return $this->role;
    }

    public function bolehTambah()
    {
        return in_array($this->role, ['admin', 'kasir']);
    }

    public function bolehEdit()
    {
        return in_array($this->role, ['admin', 'kasir']);
    }

    public function bolehHapus()
    {
        return $this->role === 'admin';
    }

    public function wajibRole(array $daftarRole)
    {
        if (!in_array($this->role, $daftarRole)) {
            http_response_code(403);
            echo "<div style='font-family:sans-serif;padding:24px;'>Akses ditolak untuk role <b>" . htmlspecialchars($this->role) . "</b>. <a href='index.php'>Kembali</a></div>";
            exit;
        }
    }
}