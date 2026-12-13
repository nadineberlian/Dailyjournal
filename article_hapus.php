<?php
//proses hapus article, dipanggil dari tombol Hapus di tabel article
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

//hanya lewat POST supaya tidak terhapus hanya karena link dibuka
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) ($_POST['id'] ?? 0);

    //ambil nama gambar dulu supaya file-nya ikut dihapus
    $stmt = $conn->prepare("SELECT gambar FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row) {
        if (!empty($row['gambar']) && is_file("img/" . $row['gambar'])) {
            unlink("img/" . $row['gambar']);
        }
        $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $_SESSION['flash'] = "Article berhasil dihapus.";
    }
}

header("location:admin.php?page=article");
exit;
?>
