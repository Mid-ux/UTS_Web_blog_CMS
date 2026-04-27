<?php
include 'koneksi.php';

// Pastikan ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Menggunakan prepared statement sesuai ketentuan keamanan [cite: 623]
    $stmt = $conn->prepare("SELECT * FROM penulis WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    header('Content-Type: application/json');
    echo json_encode($data);
}
?>