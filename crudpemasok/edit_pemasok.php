<?php
session_start();
if ($_SESSION['level'] != 'Pemasok') {
    header("Location: login.php");
    exit;
}

include '../login_project/config.php';

// Ambil ID bahan
if (!isset($_GET['id'])) {
    header("Location: dashboard_suplier.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data bahan & detail-nya
$query = mysqli_query($conn, "
    SELECT bbj.*, dbbj.tgl_kadaluarsa, dbbj.harga_bahan_baku, dbbj.kualitas_bahan, dbbj.id_d_b_k
    FROM bahan_baku_jamu bbj
    JOIN detail_bahan_baku_jamu dbbj ON bbj.id_d_b_k = dbbj.id_d_b_k
    WHERE bbj.id_b_k = $id
");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_bahan'];
    $satuan = $_POST['satuan'];
    $sisa = $_POST['sisa_bahan'];
    $kualitas = $_POST['kualitas_bahan'];
    $harga = $_POST['harga_bahan'];
    $kadaluarsa = $_POST['tgl_kadaluarsa'];
    $id_d_b_k = $_POST['id_d_b_k'];

    // Update 2 tabel
    $updateBahan = "UPDATE bahan_baku_jamu 
                    SET nama_bahan_baku='$nama', satuan='$satuan', sisa_bahan_baku='$sisa' 
                    WHERE id_b_k = $id";

    $updateDetail = "UPDATE detail_bahan_baku_jamu 
                     SET kualitas_bahan='$kualitas', harga_bahan_baku='$harga', tgl_kadaluarsa='$kadaluarsa' 
                     WHERE id_d_b_k = $id_d_b_k";

    if (mysqli_query($conn, $updateBahan) && mysqli_query($conn, $updateDetail)) {
        header("Location: dashboard_suplier.php");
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
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            Edit Bahan Baku
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="id_d_b_k" value="<?= $data['id_d_b_k'] ?>">

                <div class="mb-3">
                    <label>Nama Bahan</label>
                    <input type="text" name="nama_bahan" class="form-control" value="<?= $data['nama_bahan_baku'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="<?= $data['satuan'] ?>">
                </div>

                <div class="mb-3">
                    <label>Sisa Stok</label>
                    <input type="number" name="sisa_bahan" class="form-control" value="<?= $data['sisa_bahan_baku'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Kualitas Bahan</label>
                    <input type="text" name="kualitas_bahan" class="form-control" value="<?= $data['kualitas_bahan'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Harga Bahan</label>
                    <input type="number" name="harga_bahan" class="form-control" value="<?= $data['harga_bahan_baku'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Tanggal Kadaluarsa</label>
                    <input type="date" name="tgl_kadaluarsa" class="form-control" value="<?= $data['tgl_kadaluarsa'] ?>" required>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                    <a href="dashboard_suplier.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
