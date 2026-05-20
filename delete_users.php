<?php

include 'login_project/config.php';

// Cek apakah parameter id_pengguna telah diterima dari URL
if (isset($_GET['id_pengguna'])) {
    // Tangkap id_pengguna dari URL
    $id_pengguna = $_GET['id_pengguna'];

    // Buat query untuk menghapus pengguna berdasarkan id_pengguna
    $query = "DELETE FROM users WHERE id_pengguna = '$id_pengguna'";

    // Jalankan query
    if ($conn->query($query) === TRUE) {
        // Redirect kembali ke halaman sebelumnya dengan pesan sukses
        header("Location: users.php?delete_success=true");
        exit();
    } else {
        // Redirect kembali ke halaman sebelumnya dengan pesan error jika query gagal
        header("Location: users.php?delete_error=true");
        exit();
    }
} else {
    // Redirect kembali ke halaman sebelumnya jika parameter kd_user tidak diterima
    header("Location:users.php.php");
    exit();
}
