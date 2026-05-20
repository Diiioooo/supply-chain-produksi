<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Produksi') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image" href="../img/logos.png">
    <title>Produksi - Bahan Baku</title>
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #212529;">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../login_project/dashboard_produksi.php">
                <div class="sidebar-brand-icon"><i class="fas fa-cogs"></i></div><div class="sidebar-brand-text mx-3">Produksi</div>
            </a><hr class="sidebar-divider my-0">
            <li class="nav-item"><a class="nav-link" href="../produksi_jamu/index2.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Produksi Jamu</span></a></li>
            <li class="nav-item"><a class="nav-link" href="../login_project/logout.php"><i class="fas fa-fw fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
                    <h1 class="h3 mb-0 text-gray-800">Manajemen Produksi Jamu</h1>
                </nav>

                <div class="container-fluid">
                    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
                        <div class="container">
                            <span class="navbar-brand">Produksi Jamu</span>
                            <div class="collapse navbar-collapse">
                                <ul class="navbar-nav me-auto">
                                    <li class="nav-item"><a class="nav-link" href="../login_project/dashboard_produksi.php">Jadwal Produksi</a></li>
                                    <li class="nav-item"><a class="nav-link" href="resep.php">Formulasi Resep</a></li>
                                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="bahan_baku.php">Bahan Baku</a></li>
                                    <li class="nav-item"><a class="nav-link" href="produk_jadi.php">Produk Jadi</a></li>
                                    <li class="nav-item"><a class="nav-link" href="hasil_produk.php">Catatan Hasil Produksi</a></li>
                                </ul>
                            </div>
                        </div>
                    </nav>

                    <main>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h3 mb-0 text-gray-800">Daftar Bahan Baku</h1>
                            <button type="button" class="btn btn-primary" id="btnTambahBahanBaku"><i class="fas fa-plus"></i> Tambah Bahan Baku</button>
                        </div>
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr><th>ID</th><th>Nama Bahan</th><th>Satuan</th><th>Stok Saat Ini</th><th>Aksi</th></tr>
                                        </thead>
                                        <tbody id="bahanBakuTableBody"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
            <footer class="sticky-footer bg-white mt-4">
                <div class="container my-auto"><div class="copyright text-center my-auto"><span>Hak Cipta &copy; Supply Chain Jamu Madura 2025</span></div></div>
            </footer>
        </div>
    </div>

    <div class="modal fade" id="bahanBakuModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title" id="bahanBakuModalLabel">Form Bahan Baku</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form id="bahanBakuForm">
                        <input type="hidden" id="bahanBakuId" name="id">
                        <div class="mb-3"><label for="bahanBakuNama" class="form-label">Nama Bahan</label><input type="text" class="form-control" id="bahanBakuNama" name="nama_bahan" required></div>
                        <div class="mb-3"><label for="bahanBakuSatuan" class="form-label">Satuan Utama (e.g., Kg, Liter)</label><input type="text" class="form-control" id="bahanBakuSatuan" name="satuan_utama" required></div>
                        <div class="mb-3"><label for="bahanBakuStok" class="form-label">Stok Saat Ini</label><input type="number" step="0.01" class="form-control" id="bahanBakuStok" name="stok_saat_ini" required></div>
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
        const API_URL = 'api_bahan_baku.php';
        const modal = new bootstrap.Modal(document.getElementById('bahanBakuModal'));
        const form = document.getElementById('bahanBakuForm');
        const tableBody = document.getElementById('bahanBakuTableBody');

        const fetchAndRenderTable = async () => {
            try {
                const response = await fetch(`${API_URL}?action=read`);
                const data = await response.json();
                tableBody.innerHTML = '';
                data.forEach(item => {
                    const row = `
                        <tr>
                            <td>${item.id_b_k}</td>
                            <td>${item.nama_bahan_baku}</td>
                            <td>${item.satuan || '-'}</td>
                            <td>${item.sisa_bahan_baku}</td>
                            <td>
                                <button class="btn btn-sm btn-warning btn-edit" data-id="${item.id_b_k}"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="${item.id_b_k}"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>`;
                    tableBody.innerHTML += row;
                });
            } catch (error) { console.error('Error rendering table:', error); }
        };

        const handleFormSubmit = async (e) => {
            e.preventDefault();
            const id = document.getElementById('bahanBakuId').value;
            const action = id ? 'update' : 'create';
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            const response = await fetch(`${API_URL}?action=${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            alert(result.message);
            if (result.success) {
                modal.hide();
                fetchAndRenderTable();
            }
        };

        const handleEditClick = async (id) => {
            const response = await fetch(`${API_URL}?action=read_single&id=${id}`);
            const data = await response.json();
            document.getElementById('bahanBakuModalLabel').textContent = 'Edit Bahan Baku';
            document.getElementById('bahanBakuId').value = data.id_b_k;
            document.getElementById('bahanBakuNama').value = data.nama_bahan_baku;
            document.getElementById('bahanBakuSatuan').value = data.satuan;
            document.getElementById('bahanBakuStok').value = data.sisa_bahan_baku;
            modal.show();
        };

        const handleDeleteClick = async (id) => {
            if (!confirm(`Yakin ingin menghapus bahan baku ID ${id}?`)) return;
            const response = await fetch(`${API_URL}?action=delete`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const result = await response.json();
            alert(result.message);
            if (result.success) fetchAndRenderTable();
        };
        
        document.getElementById('btnTambahBahanBaku').addEventListener('click', () => {
            form.reset();
            document.getElementById('bahanBakuModalLabel').textContent = 'Tambah Bahan Baku';
            document.getElementById('bahanBakuId').value = '';
            modal.show();
        });

        tableBody.addEventListener('click', (e) => {
            const button = e.target.closest('button');
            if (!button) return;
            const id = button.dataset.id;
            if (button.classList.contains('btn-edit')) handleEditClick(id);
            if (button.classList.contains('btn-delete')) handleDeleteClick(id);
        });

        form.addEventListener('submit', handleFormSubmit);
        fetchAndRenderTable();
    });
    </script>
</body>
</html>