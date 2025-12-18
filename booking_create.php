<?php
include 'koneksi.php';
$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$villa_id = $data['villa_id'];
$check_in = $data['check_in'];   // Format YYYY-MM-DD
$check_out = $data['check_out']; // Format YYYY-MM-DD
$total = $data['total_harga'];

$query = "INSERT INTO bookings (user_id, villa_id, check_in, check_out, total_harga, status) 
          VALUES ('$user_id', '$villa_id', '$check_in', '$check_out', '$total', 'pending')";

if (mysqli_query($koneksi, $query)) {
    echo json_encode(["status" => "success", "message" => "Booking berhasil!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal: " . mysqli_error($koneksi)]);
}
?>