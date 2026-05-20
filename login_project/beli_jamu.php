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

// Ambil id_pengguna dari username
$get_user = mysqli_query($conn, "SELECT id_pengguna FROM users WHERE username = '$username'");
$data_user = mysqli_fetch_assoc($get_user);
$id_pengguna = $data_user['id_pengguna'];

 
$username = $_SESSION['username'];

if (isset($_POST['submit'])) {
    $nama_jamu = $_POST['nama_jamu'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    // ✅ Ambil harga dari deskripsi_jamu
    $cek = mysqli_query($conn, "SELECT harga_jamu FROM deskripsi_jamu WHERE nama_jamu = '$nama_jamu'");
    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);
        $harga = $data['harga_jamu'];
        $total = $harga * $jumlah;

        // ✅ Simpan ke tabel permintaan_jamu
        $query = "INSERT INTO permintaan_jamu 
                  (id_pengguna, nama_jamu, jumlah, keterangan, harga_satuan, total_harga)
                  VALUES ('$id_pengguna', '$nama_jamu', '$jumlah', '$keterangan', '$harga', '$total')";
        mysqli_query($conn, $query);
        echo "<script>alert('Permintaan berhasil dikirim!'); window.location='beli_jamu.php';</script>";
    } else {
        echo "<script>alert('Nama jamu tidak ditemukan.');</script>";
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Beli Jamu</title>
    <link rel="icon" type="image" href="img/logos.png">
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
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
                    <h1 class="h4 mb-0 text-gray-800">Beli Jamu</h1>
                </div>

                <!-- Form Beli Jamu -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-dark">
                        <h6 class="m-0 font-weight-bold text-white">Form Pembelian</h6>
                    </div>
                    <div class="card-body">
                    <form method="POST">
                    <form method="POST">
  <div class="form-group">
    <label>Nama Jamu</label>
    <select name="nama_jamu" id="nama_jamu" class="form-control" required>
      <option value="">-- Pilih Jamu --</option>
      <?php
      $data_jamu = mysqli_query($conn, "SELECT * FROM deskripsi_jamu");
      while ($jamu = mysqli_fetch_assoc($data_jamu)) {
          echo "<option value='{$jamu['nama_jamu']}'>{$jamu['nama_jamu']}</option>";
      }
      ?>
    </select>
  </div>

  <div class="form-group">
    <label>Jumlah</label>
    <input type="number" name="jumlah" id="jumlah" class="form-control" required>
  </div>

  <div class="form-group">
    <label>Harga Satuan</label>
    <input type="text" name="harga_jamu" id="harga" class="form-control" readonly>
  </div>

  <div class="form-group">
    <label>Total Harga</label>
    <input type="text" name="total_harga" id="total_harga" class="form-control" readonly>
  </div>

  <div class="form-group">
    <label>Keterangan</label>
    <textarea name="keterangan" class="form-control"></textarea>
  </div>

  <button type="submit" name="submit" class="btn btn-success">Kirim Permintaan</button>
</form>


                    </div>
                </div>

                <!-- Riwayat Permintaan -->
                <!-- <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-dark">
                        <h6 class="m-0 font-weight-bold text-white">Riwayat Permintaan Jamu</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Jamu</th>
                                        <th>Jumlah</th>
                                        <th>Keterangan</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result = mysqli_query($conn, "SELECT * FROM permintaan_jamu WHERE id_pengguna='$id_pengguna' ORDER BY id_permintaan DESC");
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<tr>
                                            <td>{$row['id_permintaan']}</td>
                                            <td>{$row['nama_jamu']}</td>
                                            <td>{$row['jumlah']}</td>
                                            <td>{$row['keterangan']}</td>
                                            <td>{$row['status']}</td>
                                            <td>{$row['tanggal_permintaan']}</td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> -->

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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function formatRupiah(angka) {
  if (!angka) return '';
  angka = angka.toString().replace(/[^,\d]/g, '');
  var split = angka.split(',');
  var sisa = split[0].length % 3;
  var rupiah = split[0].substr(0, sisa);
  var ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  if (ribuan) {
    var separator = sisa ? '.' : '';
    rupiah += separator + ribuan.join('.');
  }

  rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
  return 'Rp ' + rupiah;
}

$(document).ready(function () {
  $('#nama_jamu').change(function () {
    var nama_jamu = $(this).val();
    if (nama_jamu !== '') {
      $.ajax({
        url: 'get_harga_jamu.php',
        type: 'POST',
        data: { nama_jamu: nama_jamu },
        success: function (response) {
          var harga = parseInt(response);
          $('#harga').val(formatRupiah(harga));
          $('#harga').data('raw', harga); // nilai mentah disimpan
          $('#jumlah').trigger('input');
        }
      });
    } else {
      $('#harga').val('');
      $('#harga').data('raw', 0);
      $('#total_harga').val('');
    }
  });

  $('#jumlah').on('input', function () {
    var harga = $('#harga').data('raw');
    var jumlah = parseInt($('#jumlah').val());
    if (!isNaN(harga) && !isNaN(jumlah)) {
      var total = harga * jumlah;
      $('#total_harga').val(formatRupiah(total));
    } else {
      $('#total_harga').val('');
    }
  });
});
</script>


</body>
</html>
