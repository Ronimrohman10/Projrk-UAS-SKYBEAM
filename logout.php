<?php 
session_start();

// Hapus semua data session
$_SESSION = [];
session_unset();
session_destroy();

// Arahkan balik ke halaman login
header("Location: login.php");
exit;
?>
