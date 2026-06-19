<?php
// tugas.php

class Tugas {
    public $id;
    public $nama_tugas;
    public $status;
    public $deskripsi;
    public $deadline;

    public function __construct($id, $nama_tugas, $status, $deskripsi, $deadline) {
        $this->id         = $id;
        $this->nama_tugas = $nama_tugas;
        $this->status     = $status;
        $this->deskripsi  = $deskripsi;
        $this->deadline   = $deadline;
    }

    public function toggleStatus($conn) {
        $newStatus = ($this->status == 'selesai') ? 'belum' : 'selesai';
        $stmt = $conn->prepare("UPDATE tugas_user SET status = ? WHERE id_tugas = ?");
        $stmt->bind_param("si", $newStatus, $this->id);
        return $stmt->execute();
    }

    public function hapusTugas($conn) {
        $stmt = $conn->prepare("DELETE FROM tugas_user WHERE id_tugas = ?");
        $stmt->bind_param("i", $this->id);
        return $stmt->execute();
    }

    public static function tambahTugas($conn, $id_user, $nama, $deskripsi, $deadline) {
        $nama      = mysqli_real_escape_string($conn, trim($nama));
        $deskripsi = mysqli_real_escape_string($conn, trim($deskripsi));
        $deadline_val = !empty($deadline) ? "'$deadline'" : "NULL";
        $sql = "INSERT INTO tugas_user (id_user, nama_tugas, deskripsi, deadline, status)
                VALUES ('$id_user', '$nama', '$deskripsi', $deadline_val, 'belum')";
        return mysqli_query($conn, $sql);
    }
}
?>
