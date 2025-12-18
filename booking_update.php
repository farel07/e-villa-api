<?php
include 'koneksi.php';
$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$status = $data['status']; // 'approved' atau 'rejected'

$query = "UPDATE bookings SET status = '$status' WHERE id = '$id'";

if (mysqli_query($koneksi, $query)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>