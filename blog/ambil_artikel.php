<?php
include 'koneksi.php';

$sql = "SELECT artikel.*, 
               penulis.nama_depan, penulis.nama_belakang, 
               kategori_artikel.nama_kategori 
        FROM artikel
        JOIN penulis ON artikel.id_penulis = penulis.id
        JOIN kategori_artikel ON artikel.id_kategori = kategori_artikel.id
        ORDER BY artikel.id DESC";

$result = $conn->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>