<?php
include 'koneksi.php';

// Penting: Set header agar browser tahu ini adalah JSON
header('Content-Type: application/json');

// Matikan error reporting agar tidak merusak format JSON jika ada peringatan kecil
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = $_POST['nama_kategori'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';

    if (empty($nama_kategori)) {
        echo json_encode(['status' => 'error', 'message' => 'Nama kategori tidak boleh kosong']);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama_kategori, $keterangan);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan ke database']);
        }
    } catch (Exception $e) {
        // Jika nama kategori sama (Duplicate Entry)
        echo json_encode(['status' => 'error', 'message' => 'Kategori ini sudah ada!']);
    }
}
?>