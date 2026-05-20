<?php
session_start();
// Pastikan path ke config.php sudah benar
include '../login_project/config.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk Sistem - jamuuu</title>
    <style>
        body { margin: 0; padding: 0; background: url("../assets/bg_jamu.png") no-repeat center center fixed; background-size: cover; font-family: 'Segoe UI', sans-serif; }
        .overlay { background-color: rgba(120, 90, 60, 0.4); position: absolute; top: 0; left: 0; right: 0; bottom: 0; }
        .login-box { position: relative; max-width: 350px; margin: 100px auto; background-color: rgba(255, 255, 255, 0.85); border-radius: 10px; padding: 30px; text-align: center; box-shadow: 0 8px 16px rgba(0,0,0,0.2); }
        .login-box img { width: 60px; margin-bottom: 10px; }
        h2 { margin-bottom: 5px; color: #2c3e50; }
        p { color: #555; margin-bottom: 25px; }
        input[type="text"], input[type="password"] { width: 100%; box-sizing: border-box; padding: 12px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
        .btn { width: 100%; padding: 12px; background-color: #388e3c; color: white; border: none; border-radius: 6px; margin-top: 10px; font-size: 15px; cursor: pointer; }
        .btn:hover { background-color: #2e7d32; }
        a { color: #0077cc; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .footer { margin-top: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
<div class="overlay"></div>
<div class="login-box">
    <img src="../assets/logo_jamu.png" alt="Logo jamuuu">
    <h2>Masuk Sistem</h2>
    <p>Manajemen Supply Chain Jamu Madura</p>

    <?php
        if(isset($_GET['error'])) {
            echo '<p style="color: red; font-size: 14px;">Login gagal! Username atau password salah.</p>';
        }
    ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Kata Sandi" required>
        <button type="submit" name="login" class="btn">Masuk</button>
    </form>
    <p class="footer">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    <div class="footer">&copy; 2025 Supply Chain Jamu Madura. Hak Cipta Dilindungi.</div>
</div>

<?php
// Blok PHP untuk memproses login
if (isset($_POST['login'])) {
    // Ambil data dari form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // --- PERBAIKAN KEAMANAN: Menggunakan Prepared Statement untuk mencegah SQL Injection ---
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Cek jika pengguna ditemukan
    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $data['password'])) {
            // Jika login berhasil, simpan semua data ke SESSION

            // =========================================================================
            // DITAMBAHKAN: Menyimpan ID pengguna ke session, ini adalah KUNCI masalahnya
            $_SESSION['id_pengguna'] = $data['id_pengguna'];
            // =========================================================================

            $_SESSION['username'] = $data['username'];
            $_SESSION['level'] = $data['level'];

            // Arahkan ke dashboard yang sesuai
            switch ($data['level']) {
                case 'Admin': header("Location: dashboard_admin2.php"); break;
                case 'Produksi': header("Location: ../produksi_jamu/resep.php"); break; // Langsung ke halaman resep
                case 'Distributor': header("Location: dashboard_distributor.php"); break;
                case 'Pemasok': header("Location: dashboard_suplier.php"); break;
                case 'Retailer': header("Location: dashboard_retailer.php"); break;
                default: header("Location: login.php?error=1"); break; // Jika level tidak dikenal
            }
            exit(); // Penting untuk menghentikan eksekusi script setelah redirect

        } else {
            // Jika password salah
            echo "<script>alert('Login gagal! Username atau password salah'); window.location.href='login.php';</script>";
        }
    } else {
        // Jika username tidak ditemukan
        echo "<script>alert('Login gagal! Username atau password salah'); window.location.href='login.php';</script>";
    }
    $stmt->close();
}
?>
</body>
</html>