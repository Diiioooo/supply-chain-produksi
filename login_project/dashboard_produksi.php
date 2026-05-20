<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Produksi') {
    header("Location: ../login.php"); 
    exit;
}
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image" href="../img/logos.png">
    <title>Produksi - Jadwal</title>
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #212529;">


            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard_produksi.php">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-person-fill-gear"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Produksi</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-link" href="../produksi_jamu/index2.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Produksi jamu</span></a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="../login_project/logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span></a>
            </li>

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>


        </ul>

        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <!-- <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form> -->

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav">
                    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>



                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>


                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <!-- <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Douglas McGee</span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                Settings
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                Activity Log
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                        <!-- </li> -->

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        
                    </div>


                    <!-- Content Row -->
                    <div class="row">
                        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                            <div class="container">
                                <a class="navbar-brand" href="#">Produksi Jamu</a>
                                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>
                                <div class="collapse navbar-collapse" id="navbarNav">
                                    <ul class="navbar-nav me-auto">
                                        <li class="nav-item">
                                            <a class="nav-link active" aria-current="page" href="../login_project/dashboard_produksi.php" >Jadwal Produksi</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link " href="../produksi_jamu/resep.php" >Formulasi Resep</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link " href="../produksi_jamu/bahan_baku.php" >Bahan Baku</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link " href="../produksi_jamu/hasil_produk.php" >Produk Jadi</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link " href="../produksi_jamu/hasil_produk.php" >Catatan Hasil Produksi</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </nav>
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Daftar Jadwal Produksi</h1>
                        <button type="button" class="btn btn-primary" id="btnBuatBaru">
                            <i class="fas fa-plus"></i> Buat Jadwal Baru
                        </button>
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama Jamu (Resep)</th>
                                            <th>Tgl Mulai</th>
                                            <th>Target Selesai</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="jadwalProduksiTableBody">
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Hak Cipta &copy; Supply Chain Jamu Madura 2025</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <div class="modal fade" id="jadwalProduksiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jadwalProduksiModalLabel">Form Jadwal Produksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="jadwalProduksiForm">
                        <input type="hidden" id="jadwalId" name="id">
                        <div class="mb-3">
                            <label for="jadwalResepId" class="form-label">Resep Digunakan</label>
                            <select class="form-select" id="jadwalResepId" name="resep_id" required></select>
                        </div>
                        <div class="mb-3">
                            <label for="jadwalTglMulai" class="form-label">Tanggal Mulai Produksi</label>
                            <input type="date" class="form-control" id="jadwalTglMulai" name="tanggal_mulai_produksi" required>
                        </div>
                        <div class="mb-3">
                            <label for="jadwalTglSelesai" class="form-label">Tanggal Target Selesai</label>
                            <input type="date" class="form-control" id="jadwalTglSelesai" name="tanggal_selesai_target" required>
                        </div>
                        <div class="mb-3">
                            <label for="jadwalJumlahTarget" class="form-label">Jumlah Target</label>
                            <input type="number" step="1" class="form-control" id="jadwalJumlahTarget" name="jumlah_target" required>
                        </div>
                        <div class="mb-3">
                            <label for="jadwalStatus" class="form-label">Status Produksi</label>
                            <select class="form-select" id="jadwalStatus" name="status_produksi" required>
                                <option value="Dijadwalkan">Dijadwalkan</option>
                                <option value="Berjalan">Berjalan</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Tertunda">Tertunda</option>
                                <option value="Dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../js/sb-admin-2.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const API_URL = '../produksi_jamu/api_jadwal.php';
        const modalElement = document.getElementById('jadwalProduksiModal');
        const modal = new bootstrap.Modal(modalElement);
        const modalLabel = document.getElementById('jadwalProduksiModalLabel');
        const form = document.getElementById('jadwalProduksiForm');
        const tableBody = document.getElementById('jadwalProduksiTableBody');

        const fetchAndRenderTable = async () => {
            try {
                const response = await fetch(`${API_URL}?action=read`);
                const data = await response.json();
                tableBody.innerHTML = '';
                if (data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="7" class="text-center">Belum ada data.</td></tr>';
                    return;
                }
                data.forEach(item => {
                    const badgeClass = getStatusBadgeClass(item.status_produksi);

                    const row = `
                        <tr>
                            <td>${item.id_produksi}</td>
                            <td>${item.nama_jamu}</td>
                            <td>${item.tanggal_produksi}</td>
                            <td>${item.tanggal_selesai}</td>
                            <td>${item.jumlah_produksi}</td>
                            <td>
                                <span class="badge ${badgeClass}">${item.status_produksi}</span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning btn-edit" data-id="${item.id_produksi}"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="${item.id_produksi}"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>`;
                    tableBody.innerHTML += row;
                });
            } catch (error) {
                console.error('Error rendering table:', error);
                tableBody.innerHTML = '<tr><td colspan="7" class="text-center">Gagal memuat data.</td></tr>';
            }
        };
        
        const populateResepOptions = async () => {
            const resepSelect = document.getElementById('jadwalResepId');
            try {
                const response = await fetch(`${API_URL}?action=get_resep`);
                const resepList = await response.json();
                resepSelect.innerHTML = '<option value="" disabled selected>-- Pilih Resep --</option>';
                resepList.forEach(resep => {
                    resepSelect.innerHTML += `<option value="${resep.id_d_jamu}">${resep.nama_jamu}</option>`;
                });
            } catch (error) {
                console.error('Error fetching resep:', error);
            }
        };

        const getStatusBadgeClass = (status) => {
            switch (status) {
                case 'Berjalan':
                    return 'bg-primary'; // Biru
                case 'Selesai':
                    return 'bg-success'; // Hijau
                case 'Tertunda':
                    return 'bg-warning text-dark'; // Kuning (text-dark agar tulisan lebih jelas)
                case 'Dibatalkan':
                    return 'bg-danger';  // Merah
                case 'Dijadwalkan':
                default:
                    return 'bg-secondary'; // Abu-abu
            }
        };

        const handleFormSubmit = async (e) => {
            e.preventDefault();
            const id = document.getElementById('jadwalId').value;
            const action = id ? 'update' : 'create';
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch(`${API_URL}?action=${action}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (result.success) {
                    modal.hide();
                    alert(result.message);
                    fetchAndRenderTable();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error submitting form:', error);
            }
        };

        const handleEditClick = async (id) => {
            try {
                const response = await fetch(`${API_URL}?action=read_single&id=${id}`);
                const data = await response.json();
                modalLabel.textContent = 'Edit Jadwal Produksi';
                document.getElementById('jadwalId').value = data.id_produksi;
                document.getElementById('jadwalResepId').value = data.id_d_jamu;
                document.getElementById('jadwalTglMulai').value = data.tanggal_produksi;
                document.getElementById('jadwalTglSelesai').value = data.tanggal_selesai;
                document.getElementById('jadwalJumlahTarget').value = data.jumlah_produksi;
                document.getElementById('jadwalStatus').value = data.status_produksi;
                modal.show();
            } catch (error) {
                console.error('Error fetching data for edit:', error);
            }
        };

        const handleDeleteClick = async (id) => {
            if (!confirm(`Apakah Anda yakin ingin menghapus jadwal dengan ID ${id}?`)) {
                return;
            }
            try {
                const response = await fetch(`${API_URL}?action=delete`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                });
                const result = await response.json();
                if (result.success) {
                    alert(result.message);
                    fetchAndRenderTable();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error deleting data:', error);
            }
        };

        document.getElementById('btnBuatBaru').addEventListener('click', () => {
            form.reset();
            modalLabel.textContent = 'Buat Jadwal Baru';
            document.getElementById('jadwalId').value = '';
            modal.show();
        });

        tableBody.addEventListener('click', (e) => {
            if (e.target.closest('.btn-edit')) {
                const id = e.target.closest('.btn-edit').dataset.id;
                handleEditClick(id);
            }
            if (e.target.closest('.btn-delete')) {
                const id = e.target.closest('.btn-delete').dataset.id;
                handleDeleteClick(id);
            }
        });

        form.addEventListener('submit', handleFormSubmit);

        // Inisialisasi
        fetchAndRenderTable();
        populateResepOptions();
    });
    </script>
</body>
</html>