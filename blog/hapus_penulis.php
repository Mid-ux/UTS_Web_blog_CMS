<?php
include 'koneksi.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Cek dulu apakah penulis punya artikel (untuk keamanan tambahan)
    $cek = $conn->prepare("SELECT id FROM artikel WHERE id_penulis = ?");
    $cek->bind_param("i", $id);
    $cek->execute();
    if ($cek->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Penulis tidak bisa dihapus karena sudah memiliki artikel!']);
        exit;
    }

    // Ambil nama foto untuk dihapus dari folder
    $query_foto = $conn->prepare("SELECT foto FROM penulis WHERE id = ?");
    $query_foto->bind_param("i", $id);
    $query_foto->execute();
    $data_foto = $query_foto->get_result()->fetch_assoc();

    $stmt = $conn->prepare("DELETE FROM penulis WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Hapus file foto dari server jika bukan default.png
        if ($data_foto['foto'] != 'default.png' && file_exists('uploads_penulis/' . $data_foto['foto'])) {
            unlink('uploads_penulis/' . $data_foto['foto']);
        }
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data.']);
    }
}
?>