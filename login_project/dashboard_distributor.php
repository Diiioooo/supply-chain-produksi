<?php
session_start();

// Cek login dan level
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'Distributor') {
    header("Location: login.php");
    exit;
}

include 'config.php';
$username = $_SESSION['username'];

// Ambil id_pengguna
$get_user = mysqli_query($conn, "SELECT id_pengguna FROM users WHERE username = '$username'");
if ($get_user && mysqli_num_rows($get_user) > 0) {
    $data_user = mysqli_fetch_assoc($get_user);
    $id_pengguna = $data_user['id_pengguna'];
} else {
    echo "ID pengguna tidak ditemukan."; exit;
}

// Simpan/update pengiriman
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['atur_pengiriman'])) {
    $id_permintaan = $_POST['id_permintaan'];
    $status = $_POST['status_pengiriman'];
    $keterangan = $_POST['keterangan'];

    $cek = mysqli_query($conn, "SELECT * FROM pengiriman WHERE id_permintaan = '$id_permintaan'");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "UPDATE pengiriman SET status_pengiriman='$status', keterangan='$keterangan' WHERE id_permintaan='$id_permintaan'");
    } else {
        mysqli_query($conn, "INSERT INTO pengiriman (id_permintaan, status_pengiriman, keterangan) VALUES ('$id_permintaan', '$status', '$keterangan')");
    }

    echo "<script>alert('Status pengiriman berhasil diperbarui'); location.href='dashboard_distributor.php';</script>";
}

// Ambil data permintaan & status pengiriman
$result = mysqli_query($conn, "
    SELECT pj.id_permintaan, pj.nama_jamu, pj.jumlah, pj.tanggal_permintaan,
           pg.status_pengiriman, pg.keterangan
    FROM permintaan_jamu pj
    LEFT JOIN pengiriman pg ON pj.id_permintaan = pg.id_permintaan
    WHERE pj.status = 'diterima'
");


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Distributor Dashboard</title>
    <link rel="icon" type="image" href="img/logos.png">
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">
    <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #212529;">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard_distributor.php">
            <div class="sidebar-brand-icon"><i class="bi bi-person-fill-gear"></i></div>
            <div class="sidebar-brand-text mx-3">Distributor</div>
        </a>
        <hr class="sidebar-divider my-0">
        <li class="nav-item active"><a class="nav-link" href="dashboard_distributor.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a></li>
        <li class="nav-item active"><a class="nav-link" href="logout.php"><i class="fas fa-fw fa-sign-out-alt"></i><span>Logout</span></a></li>
        <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
                <ul class="navbar-nav ml-auto"><div class="topbar-divider d-none d-sm-block"></div></ul>
            </nav>

            <div class="container-fluid">
                <h1 class="h4 mb-4 text-gray-800">Dashboard Pengiriman</h1>

                <div class="card shadow mb-4" style="background-color: #B5C18E;">
                    <div class="card-body">
                        <h5 class="text-dark font-weight-bold">Permintaan yang Diterima</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered" style="font-size: 14px; background: white;">
                                <thead class="thead-dark">
                                <tr>
                                    <th>ID Permintaan</th>
                                    <th>Nama Jamu</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                    <th>Status Pengiriman</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= $row['id_permintaan']; ?></td>
                                        <td><?= $row['nama_jamu']; ?></td>
                                        <td><?= $row['jumlah']; ?></td>
                                        <td><?= $row['tanggal_permintaan']; ?></td>
                                        <td><?= $row['status_pengiriman'] ?? 'Belum Diatur'; ?></td>
                                        <td><?= $row['keterangan'] ?? '-'; ?></td>

                                        <td>
                                            <form method="POST" class="form-inline">
                                                <input type="hidden" name="id_permintaan" value="<?= $row['id_permintaan']; ?>">
                                                <select name="status_pengiriman" required class="form-control mb-2">
                                                    <option value="">Pilih</option>
                                                    <option value="pending">Pending</option>
                                                    <option value="dikirim">Dikirim</option>
                                                    <option value="diterima">Diterima</option>
                                                </select>
                                                <input type="text" name="keterangan" placeholder="Keterangan" class="form-control mb-2">
                                                <button type="submit" name="atur_pengiriman" class="btn btn-primary btn-sm">Simpan</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                            <?php if (mysqli_num_rows($result) == 0): ?>
                                <div class="text-center">Belum ada permintaan yang diterima.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto text-center">
                <span>2025 Supply Chain Jamu Madura. Hak Cipta Dilindungi.</span>
            </div>
        </footer>
    </div>
</div>

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../js/sb-admin-2.min.js"></script>
</body>
</html>