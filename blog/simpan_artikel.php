<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Matikan error reporting agar tidak merusak JSON jika ada notice
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_penulis  = $_POST['id_penulis'];
    $id_kategori = $_POST['id_kategori'];
    $judul       = $_POST['judul'];
    $isi         = $_POST['isi'];

    // 1. Logika Hari & Tanggal Otomatis (Sesuai soal UTS)
    $daftar_hari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
    $hari_ini    = $daftar_hari[date('w')];
    $tgl_sekarang = date('d-m-Y');
    $hari_tanggal = "$hari_ini, $tgl_sekarang";

    // 2. Logika Upload Gambar
    $gambar_nama = 'default_artikel.jpg'; // Nama file default

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $file_tmp  = $_FILES['gambar']['tmp_name'];
        $file_name = $_FILES['gambar']['name'];
        $extension = pathinfo($file_name, PATHINFO_EXTENSION);
        
        // Buat nama file unik agar tidak bentrok
        $gambar_nama = "art_" . time() . "." . $extension;
        $tujuan      = 'uploads_artikel/' . $gambar_nama;

        // Pindahkan file ke folder tujuan
        if (!move_uploaded_file($file_tmp, $tujuan)) {
            $gambar_nama = 'default_artikel.jpg'; // Balik ke default jika gagal upload
        }
    }

    // 3. Simpan ke Database menggunakan Prepared Statement
    try {
        $sql = "INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissss", $id_penulis, $id_kategori, $judul, $isi, $gambar_nama, $hari_tanggal);

        if ($stmt->execute()) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Artikel berhasil diterbitkan'
            ]);
        } else {
            echo json_encode([
                'status' => 'error', 
                'message' => 'Gagal mengeksekusi perintah database'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Metode akses tidak diizinkan'
    ]);
}
?>