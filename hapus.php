<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $koneksi->query("DELETE FROM peminjaman WHERE id_peminjaman = $id");
}
header("Location: index.php");
exit;
?>
