<?php
session_start();
if ($_SESSION['level'] != 'Admin') {
    header("Location: login.php");
    exit;
}
include '../login_project/config.php'; // Ganti dengan koneksi kamu

// Ambil ID dari GET
if (!isset($_GET['id'])) {
    header("Location: manajemen_stok.php");
    exit;
}

$id = $_GET['id'];

// Ambil data yang mau diedit
$query = "SELECT bbj.*, dbbj.tgl_kadaluarsa, dbbj.harga_bahan_baku, dbbj.id_d_b_k
          FROM bahan_baku_jamu bbj
          JOIN detail_bahan_baku_jamu dbbj ON bbj.id_d_b_k = dbbj.id_d_b_k
          WHERE bbj.id_b_k = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_bahan'];
    $satuan = $_POST['satuan'];
    $sisa = $_POST['sisa_bahan'];
    $harga = $_POST['harga'];
    $kadaluarsa = $_POST['tgl_kadaluarsa'];
    $id_d_b_k = $_POST['id_d_b_k'];

    // Query update
    $updateBahan = "UPDATE bahan_baku_jamu 
                    SET nama_bahan_baku='$nama', satuan='$satuan', sisa_bahan_baku='$sisa' 
                    WHERE id_b_k = $id";
    $updateDetail = "UPDATE detail_bahan_baku_jamu 
                     SET harga_bahan_baku='$harga', tgl_kadaluarsa='$kadaluarsa' 
                     WHERE id_d_b_k = $id_d_b_k";

    if (mysqli_query($conn, $updateBahan) && mysqli_query($conn, $updateDetail)) {
        header("Location: ../login_project/manajemen_stok.php");
        exit;
    } else {
        $error = "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Bahan Baku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">
<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Bahan Baku</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="id_d_b_k" value="<?= $data['id_d_b_k'] ?>">

                <div class="mb-3">
                    <label for="nama_bahan" class="form-label">Nama Bahan</label>
                    <input type="text" id="nama_bahan" name="nama_bahan" class="form-control" value="<?= $data['nama_bahan_baku'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" id="satuan" name="satuan" class="form-control" value="<?= $data['satuan'] ?>">
                </div>

                <div class="mb-3">
                    <label for="sisa_bahan" class="form-label">Sisa Stok</label>
                    <input type="number" id="sisa_bahan" name="sisa_bahan" class="form-control" value="<?= $data['sisa_bahan_baku'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" id="harga" name="harga" class="form-control" value="<?= $data['harga_bahan_baku'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="tgl_kadaluarsa" class="form-label">Tanggal Kadaluarsa</label>
                    <input type="date" id="tgl_kadaluarsa" name="tgl_kadaluarsa" class="form-control" value="<?= $data['tgl_kadaluarsa'] ?>" required>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                    <a href="../login_project/manajemen_stok.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
