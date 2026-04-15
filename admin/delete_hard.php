<?php
include '../koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $delete_query = "DELETE FROM hardware WHERE id = '$id'";
    $result = mysqli_query($koneksi, $delete_query);
    echo json_encode(['success' => $result]);
}
?>
