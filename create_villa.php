<?php
include 'koneksi.php';

// Cek apakah ada file gambar yang dikirim
if (isset($_FILES['gambar'])) {
    $nama_file = $_FILES['gambar']['name'];
    $tmp_file = $_FILES['gambar']['tmp_name'];
    
    // Rename file agar unik (pake timestamp)
    $nama_baru = time() . "_" . $nama_file;
    $path = "uploads/" . $nama_baru;

    // Pindahkan file dari temp ke folder uploads
    if (move_uploaded_file($tmp_file, $path)) {
        // Ambil data teks (karena pake FormData, bukan JSON Raw)
        $nama = $_POST['nama_villa'];
        $deskripsi = $_POST['deskripsi'];
        $lokasi = $_POST['lokasi'];
        $harga = $_POST['harga'];
        $wa = $_POST['no_wa'];
        $maps = $_POST['maps_url']; // Link iframe Google Maps

        // URL lengkap gambar untuk disimpan di DB
        // Ganti localhost dengan IP jika nanti mau dipake di HP
        $base_url = "http://localhost/e_villa_api/uploads/"; 
        $gambar_url_full = $base_url . $nama_baru;

        $query = "INSERT INTO villas (nama_villa, deskripsi, lokasi, harga, gambar_url, no_wa, maps_url) 
                  VALUES ('$nama', '$deskripsi', '$lokasi', '$harga', '$gambar_url_full', '$wa', '$maps')";

        if (mysqli_query($koneksi, $query)) {
            echo json_encode(["status" => "success", "message" => "Berhasil upload & simpan"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal simpan DB"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal upload file"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Tidak ada gambar dipilih"]);
}
?>