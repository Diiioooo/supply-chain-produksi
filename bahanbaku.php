<?php
// ===================================================================
// BAGIAN 1: KONEKSI DAN PROSES INPUT DATA
// ===================================================================

// Sertakan file konfigurasi database
include 'login_project/config.php';

// Inisialisasi variabel untuk pesan error
$error_message = '';

// Cek jika ada pengiriman data dari form (metode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pastikan variabel POST ada sebelum digunakan
    if (isset($_POST['nama_bahan_baku']) && isset($_POST['sisa_bahan_baku'])) {
        
        // Ambil data dari form dan lakukan sanitasi untuk keamanan
        $nama_bahan = mysqli_real_escape_string($conn, $_POST['nama_bahan_baku']);
        $sisa_bahan = intval($_POST['sisa_bahan_baku']); // Pastikan ini adalah integer

        // Buat query SQL untuk memasukkan data baru
        $query_insert = "INSERT INTO bahan_baku_jamu (nama_bahan_baku, sisa_bahan_baku) VALUES ('$nama_bahan', '$sisa_bahan')";

        // Eksekusi query
        $result_insert = mysqli_query($conn, $query_insert);

        // Setelah memproses, alihkan kembali ke halaman ini (dirinya sendiri)
        // untuk mencegah pengguna mengirim ulang form saat me-refresh halaman.
        if ($result_insert) {
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            // Jika ada error saat insert, simpan pesannya untuk ditampilkan
            $error_message = "Error: Gagal menambahkan data. " . mysqli_error($conn);
        }
    }
}

// ===================================================================
// BAGIAN 2: PENGAMBILAN DATA UNTUK DITAMPILKAN DI TABEL
// ===================================================================
// Ambil semua data dari tabel, urutkan berdasarkan ID terbaru agar data baru muncul di atas
$data_bahan_baku_jamu = "SELECT * FROM bahan_baku_jamu ORDER BY id_b_k DESC";
$q_bahan_baku_jamu = mysqli_query($conn, $data_bahan_baku_jamu);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image" href="img/logos.png">

    <title>Pemasok - Bahan Baku</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">

        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #212529;">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="login_project/dashboard_suplier.php">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-cart-plus-fill"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Pemasok</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item">
                <a class="nav-link" href="login_project/dashboard_suplier.php ">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="login_project/logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span></a>
            </li>
            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button"><i class="fas fa-search fa-sm"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Data Bahan Baku Jamu</h1>
                        <button class="btn btn-primary btn-icon-split" data-toggle="modal" data-target="#addBahanBakuModal">
                            <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
                            <span class="text">Tambah Bahan Baku</span>
                        </button>
                    </div>

                    <?php
                    // Tampilkan pesan error jika ada
                    if (!empty($error_message)) {
                        echo '<div class="alert alert-danger">' . $error_message . '</div>';
                    }
                    ?>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Daftar Bahan Baku</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Bahan Baku</th>
                                                    <th>Sisa Bahan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                while ($row = mysqli_fetch_assoc($q_bahan_baku_jamu)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo htmlspecialchars($row['nama_bahan_baku']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['sisa_bahan_baku']); ?></td>
                                                    </tr>
                                                <?php
                                                    $i++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; 2025 Supply Chain Jamu Madura</span>
                    </div>
                </div>
            </footer>
            </div>
        </div>
    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <div class="modal fade" id="addBahanBakuModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Bahan Baku Baru</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nama_bahan_baku">Nama Bahan Baku</label>
                            <input type="text" class="form-control" id="nama_bahan_baku" name="nama_bahan_baku" placeholder="Masukkan nama bahan baku" required>
                        </div>
                        <div class="form-group">
                            <label for="sisa_bahan_baku">Jumlah Awal</label>
                            <input type="number" class="form-control" id="sisa_bahan_baku" name="sisa_bahan_baku" placeholder="Masukkan jumlah stok awal" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Siap untuk Pergi?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Logout" di bawah jika Anda siap untuk mengakhiri sesi Anda saat ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="login_project/logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
</body>
</html>