<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Retailer') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$username = $_SESSION['username'];
$get_user = mysqli_query($conn, "SELECT id_pengguna FROM users WHERE username = '$username'");
$data_user = mysqli_fetch_assoc($get_user);
$id_pengguna = $data_user['id_pengguna'];

$result = mysqli_query($conn, "
  SELECT pj.id_permintaan, dj.nama_jamu, pj.jumlah, pj.keterangan, 
         dj.harga_jamu, (pj.jumlah * dj.harga_jamu) AS total_harga
  FROM permintaan_jamu pj
  JOIN deskripsi_jamu dj ON pj.nama_jamu = dj.nama_jamu
  WHERE pj.id_pengguna = '$id_pengguna' AND pj.status = 'diterima'
"); 

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Retailer Dashboard</title>
    <link rel="icon" type="image" href="img/logos.png">
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #212529;">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard_retailer.php">
            <div class="sidebar-brand-icon"><i class="bi bi-person-fill-gear"></i></div>
            <div class="sidebar-brand-text mx-3">Retailer</div>
        </a>
        <hr class="sidebar-divider my-0">
        <li class="nav-item active">
            <a class="nav-link" href="dashboard_retailer.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
        </li>
        <li class="nav-item active">
            <a class="nav-link" href="beli_jamu.php"><i class="fas fa-shopping-cart"></i><span>Beli Jamu</span></a>
        </li>
        <li class="nav-item active">
            <a class="nav-link" href="logout.php"><i class="fas fa-fw fa-sign-out-alt"></i><span>Logout</span></a>
        </li>
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>
                <ul class="navbar-nav ml-auto">
                    <div class="topbar-divider d-none d-sm-block"></div>
                </ul>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h4 mb-0 text-gray-800">Dashboard</h1>
                </div>

                <div class="card shadow mb-4" style="background-color: #B5C18E;">
                    <div class="card-body">
                        <h5 class="text-dark font-weight-bold">Riwayat Jamu yang Dikirimkan</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered" style="font-size: 14px; background: white;">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>ID Jamu</th>
                                        <th>Nama Jamu</th>
                                        <th>Keterangan</th>
                                        <th>Harga</th>
                                        <th>Jumlah Dikirim</th>
                                        <th>Total Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= $row['id_permintaan']; ?></td>
                                        <td><?= $row['nama_jamu']; ?></td>
                                        <td><?= $row['keterangan']; ?></td>
                                        <td>Rp <?= number_format($row['harga_jamu'], 0, ',', '.'); ?></td>
                                        <td><?= $row['jumlah']; ?></td>
                                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto text-center">
                <span>2025 Supply Chain Jamu Madura. Hak Cipta Dilindungi.</span>
            </div>
        </footer>
    </div>
</div>

<!-- Scripts -->
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../js/sb-admin-2.min.js"></script>
</body>
</html>
