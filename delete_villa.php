<?php
include 'koneksi.php';

// Bisa pakai GET atau POST, kita pakai GET parameter biar mudah
// Contoh: delete_villa.php?id=1
$id = $_GET['id'];

$query = "DELETE FROM villas WHERE id='$id'";

if (mysqli_query($koneksi, $query)) {
    echo json_encode(["status" => "success", "message" => "Data berhasil dihapus"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal hapus"]);
}
?>