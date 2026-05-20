<?php
include 'config.php';

if (isset($_POST['nama_jamu'])) {
    $nama = $_POST['nama_jamu'];
    $result = mysqli_query($conn, "SELECT harga_jamu FROM deskripsi_jamu WHERE nama_jamu = '$nama'");
    $row = mysqli_fetch_assoc($result);
    echo $row['harga_jamu'];
}
?>
