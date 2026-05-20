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
    <title>Produksi - Formulasi Resep</title>
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #212529;">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../login_project/dashboard_produksi.php">
                <div class="sidebar-brand-icon"><i class="bi bi-person-fill-gear"></i></div>
                <div class="sidebar-brand-text mx-3">Produksi</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item">
                <a class="nav-link" href="../produksi_jamu/index2.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Produksi Jamu</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../login_project/logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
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
                            <a class="navbar-brand" href="#">Produksi Jamu</a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarNav">
                                <ul class="navbar-nav me-auto">
                                    <li class="nav-item"><a class="nav-link" href="../login_project/dashboard_produksi.php">Jadwal Produksi</a></li>
                                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="resep.php">Formulasi Resep</a></li>
                                    <li class="nav-item"><a class="nav-link" href="bahan_baku.php">Bahan Baku</a></li>
                                    <li class="nav-item"><a class="nav-link" href="produk_jadi.php">Produk Jadi</a></li>
                                    <li class="nav-item"><a class="nav-link" href="hasil_produk.php">Catatan Hasil Produksi</a></li>
                                </ul>
                            </div>
                        </div>
                    </nav>
                    <main>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h3 mb-0 text-gray-800">Daftar Resep</h1>
                            <button type="button" class="btn btn-primary" id="btnTambahResep"><i class="fas fa-plus"></i> Tambah Resep Baru</button>
                        </div>
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr><th>ID</th><th>Nama Resep</th><th>Deskripsi Singkat</th><th>Aksi</th></tr>
                                        </thead>
                                        <tbody id="resepTableBody"></tbody>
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

    <div class="modal fade" id="resepDetailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title" id="detailModalTitle">Detail Resep</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <h6>Instruksi Pembuatan:</h6><p id="detailInstruksi"></p><hr>
                    <h6>Bahan Baku yang Dibutuhkan:</h6><ul id="detailBahanList" class="list-group"></ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="resepFormModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title" id="formModalTitle">Form Resep Produksi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form id="resepProduksiForm">
                        <input type="hidden" id="resepId" name="id">
                        <div class="mb-3"><label for="resepNama" class="form-label">Nama Resep</label><input type="text" class="form-control" id="resepNama" name="nama_resep" required></div>
                        <div class="mb-3"><label for="resepInstruksi" class="form-label">Instruksi Pembuatan</label><textarea class="form-control" id="resepInstruksi" name="instruksi" rows="4"></textarea></div><hr>
                        <h5>Bahan Baku</h5><div id="resepBahanBakuContainer"></div>
                        <button type="button" class="btn btn-secondary btn-sm mt-2" id="addBahanBakuRow"><i class="fas fa-plus"></i> Tambah Bahan</button><hr>
                        <button type="submit" class="btn btn-primary">Simpan Resep</button>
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
        const API_URL = 'api_resep.php';
        let bahanBakuOptions = '';
        const detailModal = new bootstrap.Modal(document.getElementById('resepDetailModal'));
        const formModal = new bootstrap.Modal(document.getElementById('resepFormModal'));
        const tableBody = document.getElementById('resepTableBody');
        const form = document.getElementById('resepProduksiForm');
        const bahanContainer = document.getElementById('resepBahanBakuContainer');

        const preloadBahanBaku = async () => {
            try {
                const response = await fetch(`${API_URL}?action=get_bahan_baku`);
                const bahanList = await response.json();
                bahanBakuOptions = '<option value="" disabled selected>-- Pilih Bahan --</option>';
                bahanList.forEach(bahan => {
                    bahanBakuOptions += `<option value="${bahan.id_b_k}">${bahan.nama_bahan_baku}</option>`;
                });
            } catch (error) { console.error('Gagal memuat bahan baku:', error); }
        };

        const addBahanRow = (bahan = null) => {
            const newRow = document.createElement('div');
            newRow.className = 'row g-3 mb-2 align-items-center bahan-baku-row';
            newRow.innerHTML = `
                <div class="col-md-6"><select class="form-select" name="bahan_id[]" required>${bahanBakuOptions}</select></div>
                <div class="col-md-4"><input type="number" class="form-control" name="jumlah[]" placeholder="Jumlah (unit)" required min="1"></div>
                <div class="col-md-2"><button type="button" class="btn btn-danger btn-sm remove-bahan-row">&times;</button></div>`;
            bahanContainer.appendChild(newRow);
            if (bahan) {
                newRow.querySelector('select').value = bahan.id_b_k;
                newRow.querySelector('input').value = bahan.jumlah_dibutuhkan;
            }
            newRow.querySelector('.remove-bahan-row').addEventListener('click', () => newRow.remove());
        };

        const renderTable = async () => {
            try {
                const response = await fetch(`${API_URL}?action=read`);
                const list = await response.json();
                tableBody.innerHTML = '';
                if (list.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="4" class="text-center">Belum ada resep.</td></tr>';
                    return;
                }
                list.forEach(item => {
                    const row = `
                        <tr>
                            <td>${item.id_d_jamu}</td>
                            <td>${item.nama_jamu}</td>
                            <td>${(item.keterangan_jamu || '').substring(0, 70)}...</td>
                            <td>
                                <button class="btn btn-sm btn-info btn-detail" data-id="${item.id_d_jamu}"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-warning btn-edit" data-id="${item.id_d_jamu}"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="${item.id_d_jamu}"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>`;
                    tableBody.innerHTML += row;
                });
            } catch (error) { console.error('Gagal render tabel:', error); }
        };

        const handleDetailClick = async (id) => {
            const response = await fetch(`${API_URL}?action=read_single&id=${id}`);
            const data = await response.json();
            document.getElementById('detailModalTitle').textContent = `Detail Resep: ${data.detail.nama_jamu}`;
            document.getElementById('detailInstruksi').textContent = data.detail.keterangan_jamu || 'Tidak ada instruksi.';
            const bahanListElement = document.getElementById('detailBahanList');
            bahanListElement.innerHTML = '';
            data.bahan.forEach(b => {
                bahanListElement.innerHTML += `<li class="list-group-item">${b.nama_bahan_baku} - ${b.jumlah_dibutuhkan} unit</li>`;
            });
            detailModal.show();
        };

        const handleEditClick = async (id) => {
            const response = await fetch(`${API_URL}?action=read_single&id=${id}`);
            const data = await response.json();
            form.reset();
            bahanContainer.innerHTML = '';
            document.getElementById('formModalTitle').textContent = 'Edit Resep';
            document.getElementById('resepId').value = data.detail.id_d_jamu;
            document.getElementById('resepNama').value = data.detail.nama_jamu;
            document.getElementById('resepInstruksi').value = data.detail.keterangan_jamu;
            data.bahan.forEach(b => addBahanRow(b));
            formModal.show();
        };

        const handleDeleteClick = async (id) => {
            if (!confirm(`Yakin ingin menghapus resep dengan ID ${id}?`)) return;
            const response = await fetch(`${API_URL}?action=delete`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
            const result = await response.json();
            alert(result.message);
            if (result.success) renderTable();
        };

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('resepId').value;
            const action = id ? 'update' : 'create';
            const bahan_baku = Array.from(bahanContainer.querySelectorAll('.bahan-baku-row')).map(row => ({
                id: row.querySelector('select').value,
                jumlah: row.querySelector('input').value
            }));
            const data = { id: id, nama_resep: document.getElementById('resepNama').value, instruksi: document.getElementById('resepInstruksi').value, bahan_baku: bahan_baku };
            const response = await fetch(`${API_URL}?action=${action}`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
            const result = await response.json();
            alert(result.message);
            if (result.success) {
                formModal.hide();
                renderTable();
            }
        });

        document.getElementById('btnTambahResep').addEventListener('click', () => {
            form.reset();
            bahanContainer.innerHTML = '';
            document.getElementById('formModalTitle').textContent = 'Tambah Resep Baru';
            document.getElementById('resepId').value = '';
            addBahanRow();
            formModal.show();
        });
        
        document.getElementById('addBahanBakuRow').addEventListener('click', () => addBahanRow());

        tableBody.addEventListener('click', (e) => {
            const button = e.target.closest('button');
            if (!button) return;
            const id = button.dataset.id;
            if (button.classList.contains('btn-detail')) handleDetailClick(id);
            if (button.classList.contains('btn-edit')) handleEditClick(id);
            if (button.classList.contains('btn-delete')) handleDeleteClick(id);
        });

        const init = async () => {
            await preloadBahanBaku();
            await renderTable();
        };
        init();
    });
    </script>
</body>
</html>