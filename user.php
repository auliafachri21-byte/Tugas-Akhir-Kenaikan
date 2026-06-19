<?php
// user.php

class User {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    public function register($nama, $username, $password) {
        $cek = $this->db->prepare("SELECT username FROM users WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            return "Username sudah digunakan!";
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $q = $this->db->prepare("INSERT INTO users (nama, username, password) VALUES (?, ?, ?)");
        $q->bind_param("sss", $nama, $username, $hashed);

        return $q->execute() ? true : "Gagal mendaftarkan akun.";
    }

    public function login($username, $password) {
        $q = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $q->bind_param("s", $username);
        $q->execute();
        $result = $q->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['id_user']  = $user['id_user'];
                $_SESSION['nama']     = $user['nama'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'] ?? 'Siswa';
                return true;
            }
            return "Password salah!";
        }
        return "Username tidak ditemukan!";
    }

    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_unset();
        session_destroy();
    }
}
?>
