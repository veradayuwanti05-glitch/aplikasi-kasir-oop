<?php

class Auth
{
    private $db;

    public function __construct($koneksi)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = $koneksi;
    }

    public function login($username, $password)
    {
        $userAman = $this->db->real_escape_string(trim($username));
        $sql = "SELECT * FROM users WHERE username = '$userAman' LIMIT 1";
        $res = $this->db->query($sql);

        if ($res && $res->num_rows === 1) {
            $akun = $res->fetch_assoc();
            if (password_verify($password, $akun['password'])) {
                $_SESSION['user_id'] = $akun['id'];
                $_SESSION['username'] = $akun['username'];
                $_SESSION['role'] = $akun['role'];
                return true;
            }
        }
        return false;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
    }

    public function cekLogin()
    {
        return isset($_SESSION['user_id']);
    }

    public function userAktif()
    {
        if (!$this->cekLogin()) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role' => $_SESSION['role']
        ];
    }
}