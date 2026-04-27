<?php
include 'koneksi.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama gambar sebelum data dihapus
    $query = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $data = $query->get_result()->fetch_assoc();

    $stmt = $conn->prepare("DELETE FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Hapus file fisik gambar jika bukan default
        if ($data['gambar'] != 'default_artikel.jpg' && file_exists('uploads_artikel/' . $data['gambar'])) {
            unlink('uploads_artikel/' . $data['gambar']);
        }
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus artikel.']);
    }
}
?>