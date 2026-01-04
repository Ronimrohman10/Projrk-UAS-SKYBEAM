<?php 
require_once '../config/functions.php';
$id = $_GET["id"];
if( hapusPaket($id) > 0 ) {
    echo "<script>alert('Berhasil dihapus!'); window.location='paket_wifi.php';</script>";
}

?>
