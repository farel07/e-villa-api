<?php
include 'koneksi.php';

// Pastikan menggunakan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Method invalid"]);
    exit();
}

// Ambil data teks dari $_POST (bukan JSON lagi)
$id = $_POST['id'];
$nama = $_POST['nama_villa'];
$deskripsi = $_POST['deskripsi'];
$lokasi = $_POST['lokasi'];
$harga = $_POST['harga'];
$wa = $_POST['no_wa'];
$maps = $_POST['maps_url']; // Kolom Maps Baru

// LOGIC GAMBAR
$query = "";

// Cek apakah ada file gambar baru yang dikirim?
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
    // === ADA GAMBAR BARU ===
    $nama_file = $_FILES['gambar']['name'];
    $tmp_file = $_FILES['gambar']['tmp_name'];
    $nama_baru = time() . "_" . $nama_file;
    $path = "uploads/" . $nama_baru;

    if (move_uploaded_file($tmp_file, $path)) {
        $base_url = "http://localhost/e_villa_api/uploads/"; // Sesuaikan IP jika perlu
        $gambar_url_full = $base_url . $nama_baru;

        // Query Update TERMASUK gambar_url
        $query = "UPDATE villas SET 
                    nama_villa='$nama', 
                    deskripsi='$deskripsi', 
                    lokasi='$lokasi', 
                    harga='$harga', 
                    no_wa='$wa',
                    maps_url='$maps',
                    gambar_url='$gambar_url_full' 
                  WHERE id='$id'";
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal upload gambar baru"]);
        exit();
    }
} else {
    // === TIDAK ADA GAMBAR BARU (Gambar Lama Tetap) ===
    // Query Update TANPA mengubah gambar_url
    $query = "UPDATE villas SET 
                nama_villa='$nama', 
                deskripsi='$deskripsi', 
                lokasi='$lokasi', 
                harga='$harga', 
                no_wa='$wa',
                maps_url='$maps'
              WHERE id='$id'";
}

// Eksekusi Query
if (mysqli_query($koneksi, $query)) {
    echo json_encode(["status" => "success", "message" => "Data berhasil diupdate"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal update database"]);
}
?>