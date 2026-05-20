<?php
session_start();
if ($_SESSION['level'] != 'Admin') {
    header("Location: login.php");
    exit;
}

include '../login_project/config.php'; // Sesuaikan dengan koneksi kamu

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header("Location: ../login_project/manajemen_stok.php");
    exit;
}

$id = intval($_GET['id']); // id_b_k

// Ambil id_d_b_k dulu agar bisa hapus dari kedua tabel
$getDetail = mysqli_query($conn, "SELECT id_d_b_k FROM bahan_baku_jamu WHERE id_b_k = $id");
$data = mysqli_fetch_assoc($getDetail);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}

$id_d_b_k = $data['id_d_b_k'];

// 1. Hapus dari bahan_baku_jamu (foreign key ke detail)
$deleteBahan = mysqli_query($conn, "DELETE FROM bahan_baku_jamu WHERE id_b_k = $id");

// 2. Hapus dari detail_bahan_baku_jamu
$deleteDetail = mysqli_query($conn, "DELETE FROM detail_bahan_baku_jamu WHERE id_d_b_k = $id_d_b_k");

if ($deleteBahan && $deleteDetail) {
    header("Location: ../login_project/manajemen_stok.php");
    exit;
} else {
    echo "Gagal menghapus data!";
}
?>
