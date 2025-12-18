<?php
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$password = $data['password'];

$query = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    echo json_encode([
        "status" => "success",
        "message" => "Login berhasil",
        "data" => [
            "id" => $user['id'],
            "nama" => $user['nama'],
            "role" => $user['role'] // Penting untuk frontend
        ]
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Email atau Password salah"]);
}
?>