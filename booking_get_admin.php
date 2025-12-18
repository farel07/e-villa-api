<?php
include 'koneksi.php';

// Menambahkan b.check_in, b.check_out, b.total_harga
$query = "SELECT b.id, b.status, b.tanggal_booking, b.check_in, b.check_out, b.total_harga,
          u.nama as nama_user, v.nama_villa, v.gambar_url 
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN villas v ON b.villa_id = v.id
          ORDER BY b.id DESC";

$result = mysqli_query($koneksi, $query);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);
?>