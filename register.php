<?php
include 'koneksi.php';

// Terima data JSON
$data = json_decode(file_get_contents("php://input"), true);

$nama = $data['nama'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT); // Enkripsi password
$role = 'user'; // Default register adalah user biasa

$query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', '$role')";

if (mysqli_query($koneksi, $query)) {
    echo json_encode(["status" => "success", "message" => "Register berhasil"]);
} else {
    echo json_encode(["status" => "error", "message" => "Register gagal: " . mysqli_error($koneksi)]);
}
?>