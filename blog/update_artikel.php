<?php
include 'koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $id_penulis = $_POST['id_penulis'];
    $id_kategori = $_POST['id_kategori'];
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    // Ambil data lama untuk cek gambar
    $query_lama = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
    $query_lama->bind_param("i", $id);
    $query_lama->execute();
    $hasil_lama = $query_lama->get_result()->fetch_assoc();
    $gambar_nama = $hasil_lama['gambar'];

    // Cek jika ada upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_baru = "art_" . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads_artikel/' . $gambar_baru)) {
            // Hapus gambar lama jika bukan default
            if ($gambar_nama != 'default_artikel.jpg' && file_exists('uploads_artikel/' . $gambar_nama)) {
                unlink('uploads_artikel/' . $gambar_nama);
            }
            $gambar_nama = $gambar_baru;
        }
    }

    $stmt = $conn->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?");
    $stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $gambar_nama, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
}
?>