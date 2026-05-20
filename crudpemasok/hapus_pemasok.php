
<?php
session_start();
if ($_SESSION['level'] != 'Pemasok') {
    header("Location: login.php");
    exit;
}

include '../login_project/config.php';

$id = intval($_GET['id']);

// Ambil id_d_b_k dari bahan
$getDetail = mysqli_query($conn, "SELECT id_d_b_k FROM bahan_baku_jamu WHERE id_b_k = $id");
$data = mysqli_fetch_assoc($getDetail);
$id_d_b_k = $data['id_d_b_k'] ?? 0;

// Hapus bahan dan detail-nya
mysqli_query($conn, "DELETE FROM bahan_baku_jamu WHERE id_b_k = $id");
mysqli_query($conn, "DELETE FROM detail_bahan_baku_jamu WHERE id_d_b_k = $id_d_b_k");

header("Location: dashboard_suplier.php");
exit;
?>
