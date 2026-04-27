<?php
include 'koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama_depan = $_POST['nama_depan'];
    $nama_belakang = $_POST['nama_belakang'];
    $username = $_POST['username'];

    // Ambil data lama untuk mengecek foto
    $query_lama = $conn->prepare("SELECT foto FROM penulis WHERE id = ?");
    $query_lama->bind_param("i", $id);
    $query_lama->execute();
    $hasil_lama = $query_lama->get_result()->fetch_assoc();
    $foto_nama = $hasil_lama['foto'];

    // Cek jika ada upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_baru = time() . '.' . $ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads_penulis/' . $foto_baru)) {
            // Hapus foto lama jika bukan default.png
            if ($foto_nama != 'default.png' && file_exists('uploads_penulis/' . $foto_nama)) {
                unlink('uploads_penulis/' . $foto_nama);
            }
            $foto_nama = $foto_baru;
        }
    }

    // Jika password diisi, enkripsi dan update. Jika tidak, abaikan password. [cite: 580]
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?");
        $stmt->bind_param("sssssi", $nama_depan, $nama_belakang, $username, $password, $foto_nama, $id);
    } else {
        $stmt = $conn->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, foto=? WHERE id=?");
        $stmt->bind_param("ssssi", $nama_depan, $nama_belakang, $username, $foto_nama, $id);
    }

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
}
?>