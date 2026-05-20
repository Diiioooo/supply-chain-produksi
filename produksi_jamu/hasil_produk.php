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
    <title>Produksi - Catatan Hasil</title>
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
                                    <li class="nav-item"><a class="nav-link" href="bahan_baku.php">Bahan Baku</a></li>
                                    <li class="nav-item"><a class="nav-link" href="produk_jadi.php">Produk Jadi</a></li>
                                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="hasil_produk.php">Catatan Hasil Produksi</a></li>
                                </ul>
                            </div>
                        </div>
                    </nav>

                    <main>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h3 mb-0 text-gray-800">Catatan Hasil Produksi</h1>
                            <button type="button" class="btn btn-primary" id="btnCatatHasil"><i class="fas fa-plus"></i> Catat Hasil Baru</button>
                        </div>
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr><th>ID</th><th>Produk (Batch)</th><th>Tgl Aktual</th><th>Jumlah Hasil</th><th>Kualitas</th><th>Kadaluarsa</th><th>Aksi</th></tr>
                                        </thead>
                                        <tbody id="catatanHasilTableBody"></tbody>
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

    <div class="modal fade" id="catatanHasilModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title" id="catatanHasilModalLabel">Form Catatan Hasil</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form id="catatanHasilForm">
                        <input type="hidden" id="catatanHasilId" name="id">
                        <div class="mb-3"><label for="catatanHasilJadwalId" class="form-label">Batch Produksi</label><select class="form-select" id="catatanHasilJadwalId" name="jadwal_produksi_id" required></select></div>
                        <div class="mb-3"><label for="catatanHasilTanggalAktual" class="form-label">Tanggal Produksi Aktual</label><input type="date" class="form-control" id="catatanHasilTanggalAktual" name="tanggal_produksi_aktual" required></div>
                        <div class="mb-3"><label for="catatanHasilJumlah" class="form-label">Jumlah Dihasilkan</label><input type="number" class="form-control" id="catatanHasilJumlah" name="jumlah_dihasilkan" required></div>
                        <div class="mb-3"><label for="catatanHasilKualitas" class="form-label">Kualitas Hasil</label><select class="form-select" id="catatanHasilKualitas" name="kualitas_hasil" required><option value="Baik" selected>Baik</option><option value="Cacat">Cacat</option><option value="Perlu Uji Lanjut">Perlu Uji Lanjut</option></select></div>
                        <div class="mb-3"><label for="catatanHasilKadaluarsa" class="form-label">Tanggal Kadaluarsa</label><input type="date" class="form-control" id="catatanHasilKadaluarsa" name="tanggal_kadaluarsa"></div>
                        <div class="mb-3"><label for="catatanHasilCatatan" class="form-label">Catatan Tambahan</label><textarea class="form-control" id="catatanHasilCatatan" name="catatan_tambahan" rows="3"></textarea></div>
                        <button type="submit" class="btn btn-primary">Simpan Catatan</button>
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
        const API_URL = 'api_hasil_produksi.php';
        const modal = new bootstrap.Modal(document.getElementById('catatanHasilModal'));
        const form = document.getElementById('catatanHasilForm');
        const tableBody = document.getElementById('catatanHasilTableBody');

        const populateJadwalOptions = async () => {
            const jadwalSelect = document.getElementById('catatanHasilJadwalId');
            try {
                const response = await fetch(`${API_URL}?action=get_jadwal`);
                const jadwalList = await response.json();
                jadwalSelect.innerHTML = '<option value="" disabled selected>-- Pilih Batch Produksi --</option>';
                jadwalList.forEach(jadwal => {
                    jadwalSelect.innerHTML += `<option value="${jadwal.id_produksi}">Batch #${jadwal.id_produksi} - ${jadwal.nama_jamu}</option>`;
                });
            } catch (error) { console.error('Gagal memuat jadwal:', error); }
        };

        const fetchAndRenderTable = async () => {
            try {
                const response = await fetch(`${API_URL}?action=read`);
                const data = await response.json();
                tableBody.innerHTML = '';
                data.forEach(item => {
                    const row = `
                        <tr>
                            <td>${item.id_catatan}</td>
                            <td>Batch #${item.id_produksi} (${item.nama_jamu})</td>
                            <td>${item.tanggal_aktual}</td>
                            <td>${item.jumlah_hasil}</td>
                            <td><span class="badge bg-success">${item.kualitas}</span></td>
                            <td>${item.tanggal_kadaluarsa || '-'}</td>
                            <td>
                                <button class="btn btn-sm btn-warning btn-edit" data-id="${item.id_catatan}"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="${item.id_catatan}"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>`;
                    tableBody.innerHTML += row;
                });
            } catch (error) { console.error('Gagal render tabel:', error); }
        };

        const handleFormSubmit = async (e) => {
            e.preventDefault();
            const id = document.getElementById('catatanHasilId').value;
            const action = id ? 'update' : 'create';
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            const response = await fetch(`${API_URL}?action=${action}`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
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
            document.getElementById('catatanHasilModalLabel').textContent = 'Edit Catatan Hasil';
            document.getElementById('catatanHasilId').value = data.id_catatan;
            document.getElementById('catatanHasilJadwalId').value = data.id_produksi;
            document.getElementById('catatanHasilTanggalAktual').value = data.tanggal_aktual;
            document.getElementById('catatanHasilJumlah').value = data.jumlah_hasil;
            document.getElementById('catatanHasilKualitas').value = data.kualitas;
            document.getElementById('catatanHasilKadaluarsa').value = data.tanggal_kadaluarsa;
            document.getElementById('catatanHasilCatatan').value = data.catatan;
            modal.show();
        };

        const handleDeleteClick = async (id) => {
            if (!confirm(`Yakin ingin menghapus catatan ID ${id}?`)) return;
            const response = await fetch(`${API_URL}?action=delete`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
            const result = await response.json();
            alert(result.message);
            if (result.success) fetchAndRenderTable();
        };

        document.getElementById('btnCatatHasil').addEventListener('click', () => {
            form.reset();
            document.getElementById('catatanHasilModalLabel').textContent = 'Catat Hasil Baru';
            document.getElementById('catatanHasilId').value = '';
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
        // Inisialisasi
        fetchAndRenderTable();
        populateJadwalOptions();
    });
    </script>
</body>
</html>