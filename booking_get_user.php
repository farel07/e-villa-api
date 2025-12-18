<?php
include 'koneksi.php';
$user_id = $_GET['user_id'];

$query = "SELECT b.*, v.nama_villa, v.gambar_url 
          FROM bookings b
          JOIN villas v ON b.villa_id = v.id
          WHERE b.user_id = '$user_id'
          ORDER BY b.id DESC";

$result = mysqli_query($koneksi, $query);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);
?>