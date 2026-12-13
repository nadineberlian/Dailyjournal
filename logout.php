<?php
//memulai session supaya bisa dihapus
session_start();

//hapus semua data session lalu akhiri session
session_unset();
session_destroy();

//kembali ke halaman login
header("location:login.php");
exit;
?>
