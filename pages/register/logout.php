<?php
session_start();

// Simpan pesan ke session sebelum dihapus
$_SESSION['msg'] = 'Anda berhasil logout.';

// Hapus semua session
session_unset();
session_destroy();

// Arahkan ke halaman login
header("Location: ../register/login.php");
exit;
?>
