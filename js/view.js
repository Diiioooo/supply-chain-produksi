// js/view.js

const AppView = (() => {
    const DOMElements = {
        jadwalProduksiTableBody: document.getElementById('jadwalProduksiTableBody'),
        jadwalProduksiModal: new bootstrap.Modal(document.getElementById('jadwalProduksiModal')),
        jadwalProduksiForm: document.getElementById('jadwalProduksiForm'),
        jadwalModalLabel: document.getElementById('jadwalProduksiModalLabel'),
        jadwalId: document.getElementById('jadwalId'),
        jadwalBatch: document.getElementById('jadwalBatch'),
        jadwalProdukJadiId: document.getElementById('jadwalProdukJadiId'),
        jadwalResepId: document.getElementById('jadwalResepId'),
        jadwalTglMulai: document.getElementById('jadwalTglMulai'),
        jadwalTglSelesai: document.getElementById('jadwalTglSelesai'),
        jadwalJumlahTarget: document.getElementById('jadwalJumlahTarget'),
        jadwalStatus: document.getElementById('jadwalStatus'),
        jadwalCatatan: document.getElementById('jadwalCatatan'),

        resepProduksiTableBody: document.getElementById('resepProduksiTableBody'),
        resepProduksiModal: new bootstrap.Modal(document.getElementById('resepProduksiModal')),
        resepProduksiForm: document.getElementById('resepProduksiForm'),
        resepModalLabel: document.getElementById('resepProduksiModalLabel'),
        resepId: document.getElementById('resepId'),
        resepProdukJadiId: document.getElementById('resepProdukJadiId'),
        resepNama: document.getElementById('resepNama'),
        resepInstruksi: document.getElementById('resepInstruksi'),
        resepBahanBakuContainer: document.getElementById('resepBahanBakuContainer'),
        addResepBahanBakuBtn: document.getElementById('addResepBahanBaku'),

        bahanBakuTableBody: document.getElementById('bahanBakuTableBody'),
        bahanBakuModal: new bootstrap.Modal(document.getElementById('bahanBakuModal')),
        bahanBakuForm: document.getElementById('bahanBakuForm'),
        bahanBakuModalLabel: document.getElementById('bahanBakuModalLabel'),
        bahanBakuId: document.getElementById('bahanBakuId'),
        bahanBakuNama: document.getElementById('bahanBakuNama'),
        bahanBakuSatuan: document.getElementById('bahanBakuSatuan'),
        bahanBakuStok: document.getElementById('bahanBakuStok'),

        produkJadiTableBody: document.getElementById('produkJadiTableBody'),
        produkJadiModal: new bootstrap.Modal(document.getElementById('produkJadiModal')),
        produkJadiForm: document.getElementById('produkJadiForm'),
        produkJadiModalLabel: document.getElementById('produkJadiModalLabel'),
        produkJadiId: document.getElementById('produkJadiId'),
        produkJadiNama: document.getElementById('produkJadiNama'),
        produkJadiDeskripsi: document.getElementById('produkJadiDeskripsi'),
        produkJadiSatuan: document.getElementById('produkJadiSatuan'),

        catatanHasilTableBody: document.getElementById('catatanHasilTableBody'),
        catatanHasilModal: new bootstrap.Modal(document.getElementById('catatanHasilModal')),
        catatanHasilForm: document.getElementById('catatanHasilForm'),
        catatanHasilModalLabel: document.getElementById('catatanHasilModalLabel'),
        catatanHasilId: document.getElementById('catatanHasilId'),
        catatanHasilJadwalId: document.getElementById('catatanHasilJadwalId'),
        catatanHasilTanggalAktual: document.getElementById('catatanHasilTanggalAktual'),
        catatanHasilJumlah: document.getElementById('catatanHasilJumlah'),
        catatanHasilKualitas: document.getElementById('catatanHasilKualitas'),
        catatanHasilKadaluarsa: document.getElementById('catatanHasilKadaluarsa'),
        catatanHasilCatatan: document.getElementById('catatanHasilCatatan'),

        kebutuhanBahanBakuModal: new bootstrap.Modal(document.getElementById('kebutuhanBahanBakuModal')),
        kbbBatchProduksi: document.getElementById('kbbBatchProduksi'),
        kbbNamaResep: document.getElementById('kbbNamaResep'),
        kbbJumlahTarget: document.getElementById('kbbJumlahTarget'),
        kebutuhanBahanBakuTableBody: document.getElementById('kebutuhanBahanBakuTableBody'),

        alertContainer: document.getElementById('alertContainer'),
    };

    // Helper untuk menampilkan notifikasi
    const showAlert = (message, type = 'success') => {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.setAttribute('role', 'alert');
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        DOMElements.alertContainer.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), 5000); // Hapus setelah 5 detik
    };

    // --- Render Functions ---

    const renderJadwalProduksis = (jadwals, controller) => {
        DOMElements.jadwalProduksiTableBody.innerHTML = '';
        if (jadwals.length === 0) {
            DOMElements.jadwalProduksiTableBody.innerHTML = '<tr><td colspan="8" class="text-center">Belum ada jadwal produksi.</td></tr>';
            return;
        }
        jadwals.forEach(jadwal => {
            const row = document.createElement('tr');
            const statusBadgeClass = {
                'Dijadwalkan': 'bg-secondary',
                'Berjalan': 'bg-info',
                'Selesai': 'bg-success',
                'Tertunda': 'bg-warning',
                'Dibatalkan': 'bg-danger'
            }[jadwal.status_produksi] || 'bg-secondary';

            const hasCatatan = jadwal.catatanHasil ? '<br><small class="text-success">Sudah Dicatat</small>' : '';

            row.innerHTML = `
                <td>${jadwal.batch_produksi} ${hasCatatan}</td>
                <td>${jadwal.produkJadiNama}</td>
                <td>${jadwal.resepNama}</td>
                <td>${jadwal.tanggal_mulai_produksi}</td>
                <td>${jadwal.tanggal_selesai_target}</td>
                <td>${jadwal.jumlah_target}</td>
                <td><span class="badge ${statusBadgeClass}">${jadwal.status_produksi}</span></td>
                <td>
                    <button type="button" class="btn btn-sm btn-info me-1" onclick="JadwalProduksiController.showDetail('${jadwal.id}')">Detail</button>
                    <button type="button" class="btn btn-sm btn-warning me-1" onclick="JadwalProduksiController.showEditForm('${jadwal.id}')">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="JadwalProduksiController.delete('${jadwal.id}')">Hapus</button>
                </td>
            `;
            DOMElements.jadwalProduksiTableBody.appendChild(row);
        });
    };

    const renderResepProduksis = (reseps, controller) => {
        DOMElements.resepProduksiTableBody.innerHTML = '';
        if (reseps.length === 0) {
            DOMElements.resepProduksiTableBody.innerHTML = '<tr><td colspan="3" class="text-center">Belum ada resep produksi.</td></tr>';
            return;
        }
        reseps.forEach(resep => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${resep.nama_resep}</td>
                <td>${resep.produkJadiNama}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-info me-1" onclick="ResepProduksiController.showDetail('${resep.id}')">Detail</button>
                    <button type="button" class="btn btn-sm btn-warning me-1" onclick="ResepProduksiController.showEditForm('${resep.id}')">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="ResepProduksiController.delete('${resep.id}')">Hapus</button>
                </td>
            `;
            DOMElements.resepProduksiTableBody.appendChild(row);
        });
    };

    const renderBahanBakus = (bahanBakus, controller) => {
        DOMElements.bahanBakuTableBody.innerHTML = '';
        if (bahanBakus.length === 0) {
            DOMElements.bahanBakuTableBody.innerHTML = '<tr><td colspan="4" class="text-center">Belum ada bahan baku.</td></tr>';
            return;
        }
        bahanBakus.forEach(bahanBaku => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${bahanBaku.nama_bahan}</td>
                <td>${bahanBaku.satuan_utama}</td>
                <td>${bahanBaku.stok_saat_ini.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-warning me-1" onclick="BahanBakuController.showEditForm('${bahanBaku.id}')">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="BahanBakuController.delete('${bahanBaku.id}')">Hapus</button>
                </td>
            `;
            DOMElements.bahanBakuTableBody.appendChild(row);
        });
    };

    const renderProdukJadis = (produkJadis, controller) => {
        DOMElements.produkJadiTableBody.innerHTML = '';
        if (produkJadis.length === 0) {
            DOMElements.produkJadiTableBody.innerHTML = '<tr><td colspan="4" class="text-center">Belum ada produk jadi.</td></tr>';
            return;
        }
        produkJadis.forEach(produkJadi => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${produkJadi.nama_produk}</td>
                <td>${produkJadi.deskripsi || '-'}</td>
                <td>${produkJadi.satuan_produksi}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-warning me-1" onclick="ProdukJadiController.showEditForm('${produkJadi.id}')">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="ProdukJadiController.delete('${produkJadi.id}')">Hapus</button>
                </td>
            `;
            DOMElements.produkJadiTableBody.appendChild(row);
        });
    };

    const renderCatatanHasilProduksis = (catatanHasil, controller) => {
        DOMElements.catatanHasilTableBody.innerHTML = '';
        if (catatanHasil.length === 0) {
            DOMElements.catatanHasilTableBody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada catatan hasil produksi.</td></tr>';
            return;
        }
        catatanHasil.forEach(catatan => {
            const row = document.createElement('tr');
            const kualitasBadgeClass = {
                'Baik': 'bg-success',
                'Cacat': 'bg-danger',
                'Perlu Uji Lanjut': 'bg-warning'
            }[catatan.kualitas_hasil] || 'bg-secondary';
            row.innerHTML = `
                <td>${catatan.batch_produksi} <br><small class="text-muted">(${catatan.produk_jadi_nama})</small></td>
                <td>${catatan.tanggal_produksi_aktual}</td>
                <td>${catatan.jumlah_dihasilkan.toFixed(2)}</td>
                <td><span class="badge ${kualitasBadgeClass}">${catatan.kualitas_hasil}</span></td>
                <td>${catatan.tanggal_kadaluarsa || '-'}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-info me-1" onclick="CatatanHasilProduksiController.showDetail('${catatan.id}')">Detail</button>
                    <button type="button" class="btn btn-sm btn-warning me-1" onclick="CatatanHasilProduksiController.showEditForm('${catatan.id}')">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="CatatanHasilProduksiController.delete('${catatan.id}')">Hapus</button>
                </td>
            `;
            DOMElements.catatanHasilTableBody.appendChild(row);
        });
    };

    const renderKebutuhanBahanBaku = (data) => {
        DOMElements.kbbBatchProduksi.textContent = data.batch_produksi;
        DOMElements.kbbNamaResep.textContent = data.resepNama;
        DOMElements.kbbJumlahTarget.textContent = data.jumlah_target;
        DOMElements.kebutuhanBahanBakuTableBody.innerHTML = '';
        if (data.kebutuhan_bahan_baku.length === 0) {
            DOMElements.kebutuhanBahanBakuTableBody.innerHTML = '<tr><td colspan="4" class="text-center">Tidak ada data bahan baku untuk resep ini.</td></tr>';
            return;
        }

        data.kebutuhan_bahan_baku.forEach(item => {
            const row = document.createElement('tr');
            const statusClass = item.status_ketersediaan === 'Tersedia' ? 'text-success' : 'text-danger';
            row.innerHTML = `
                <td>${item.nama_bahan}</td>
                <td>${item.jumlah_dibutuhkan} ${item.satuan}</td>
                <td>${item.stok_saat_ini} ${item.satuan}</td>
                <td class="${statusClass}">${item.status_ketersediaan}</td>
            `;
            DOMElements.kebutuhanBahanBakuTableBody.appendChild(row);
        });
        DOMElements.kebutuhanBahanBakuModal.show();
    };

    // --- Form Population Functions ---

    const populateJadwalForm = (jadwal, produkJadis, resepProduksis) => {
        DOMElements.jadwalModalLabel.textContent = jadwal ? 'Edit Jadwal Produksi' : 'Buat Jadwal Produksi';
        DOMElements.jadwalId.value = jadwal ? jadwal.id : '';
        DOMElements.jadwalBatch.value = jadwal ? jadwal.batch_produksi : '';
        DOMElements.jadwalTglMulai.value = jadwal ? jadwal.tanggal_mulai_produksi : '';
        DOMElements.jadwalTglSelesai.value = jadwal ? jadwal.tanggal_selesai_target : '';
        DOMElements.jadwalJumlahTarget.value = jadwal ? jadwal.jumlah_target : '';
        DOMElements.jadwalStatus.value = jadwal ? jadwal.status_produksi : 'Dijadwalkan';
        DOMElements.jadwalCatatan.value = jadwal ? jadwal.catatan : '';

        // Populate Produk Jadi dropdown
        DOMElements.jadwalProdukJadiId.innerHTML = '<option value="">Pilih Produk Jadi</option>';
        produkJadis.forEach(produk => {
            const option = document.createElement('option');
            option.value = produk.id;
            option.textContent = produk.nama_produk;
            if (jadwal && jadwal.produk_jadi_id === produk.id) {
                option.selected = true;
            }
            DOMElements.jadwalProdukJadiId.appendChild(option);
        });

        // Populate Resep dropdown
        DOMElements.jadwalResepId.innerHTML = '<option value="">Pilih Resep</option>';
        resepProduksis.forEach(resep => {
            const option = document.createElement('option');
            option.value = resep.id;
            option.textContent = `${resep.nama_resep} (${resep.produkJadiNama})`;
            if (jadwal && jadwal.resep_id === resep.id) {
                option.selected = true;
            }
            DOMElements.jadwalResepId.appendChild(option);
        });

        DOMElements.jadwalProduksiModal.show();
    };

    const populateResepForm = (resep, produkJadis, bahanBakus) => {
        DOMElements.resepModalLabel.textContent = resep ? 'Edit Resep Produksi' : 'Tambah Resep Produksi';
        DOMElements.resepId.value = resep ? resep.id : '';
        DOMElements.resepNama.value = resep ? resep.nama_resep : '';
        DOMElements.resepInstruksi.value = resep ? resep.instruksi : '';

        // Populate Produk Jadi dropdown
        DOMElements.resepProdukJadiId.innerHTML = '<option value="">Pilih Produk Jadi</option>';
        produkJadis.forEach(produk => {
            const option = document.createElement('option');
            option.value = produk.id;
            option.textContent = produk.nama_produk;
            if (resep && resep.produk_jadi_id === produk.id) {
                option.selected = true;
            }
            DOMElements.resepProdukJadiId.appendChild(option);
        });

        // Populate Bahan Baku for Resep
        DOMElements.resepBahanBakuContainer.innerHTML = '';
        let bahanBakuIndex = 0;
        const currentBahanBaku = resep && resep.bahan_baku ? resep.bahan_baku : [{ bahan_baku_id: '', jumlah_dibutuhkan: '', satuan: '' }];

        currentBahanBaku.forEach(bb => {
            addBahanBakuRow(bahanBakuIndex, bb, bahanBakus);
            bahanBakuIndex++;
        });

        // Show/hide remove button for initial rows
        const removeBtns = DOMElements.resepBahanBakuContainer.querySelectorAll('.remove-resep-bahan-baku');
        if (removeBtns.length > 1) {
            removeBtns.forEach(btn => btn.style.display = 'inline-block');
        } else {
            removeBtns.forEach(btn => btn.style.display = 'none');
        }

        DOMElements.resepProduksiModal.show();
    };

    const addBahanBakuRow = (index, data = {}, bahanBakus = []) => {
        const row = document.createElement('div');
        row.className = 'row mb-2 align-items-end';
        row.dataset.index = index;
        row.innerHTML = `
            <div class="col-md-5">
                <label class="form-label d-md-none">Bahan Baku</label>
                <select class="form-select" name="bahan_baku[${index}][id]" required>
                    <option value="">Pilih Bahan Baku</option>
                    ${bahanBakus.map(bb => `<option value="${bb.id}" ${data.bahan_baku_id === bb.id ? 'selected' : ''}>${bb.nama_bahan}</option>`).join('')}
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label d-md-none">Jumlah</label>
                <input type="number" step="0.01" class="form-control" name="bahan_baku[${index}][jumlah]" value="${data.jumlah_dibutuhkan || ''}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label d-md-none">Satuan</label>
                <input type="text" class="form-control" name="bahan_baku[${index}][satuan]" value="${data.satuan || ''}" required>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm remove-resep-bahan-baku">X</button>
            </div>
        `;
        DOMElements.resepBahanBakuContainer.appendChild(row);
    };

    const populateBahanBakuForm = (bahanBaku) => {
        DOMElements.bahanBakuModalLabel.textContent = bahanBaku ? 'Edit Bahan Baku' : 'Tambah Bahan Baku';
        DOMElements.bahanBakuId.value = bahanBaku ? bahanBaku.id : '';
        DOMElements.bahanBakuNama.value = bahanBaku ? bahanBaku.nama_bahan : '';
        DOMElements.bahanBakuSatuan.value = bahanBaku ? bahanBaku.satuan_utama : '';
        DOMElements.bahanBakuStok.value = bahanBaku ? bahanBaku.stok_saat_ini : '';
        DOMElements.bahanBakuModal.show();
    };

    const populateProdukJadiForm = (produkJadi) => {
        DOMElements.produkJadiModalLabel.textContent = produkJadi ? 'Edit Produk Jadi' : 'Tambah Produk Jadi';
        DOMElements.produkJadiId.value = produkJadi ? produkJadi.id : '';
        DOMElements.produkJadiNama.value = produkJadi ? produkJadi.nama_produk : '';
        DOMElements.produkJadiDeskripsi.value = produkJadi ? produkJadi.deskripsi : '';
        DOMElements.produkJadiSatuan.value = produkJadi ? produkJadi.satuan_produksi : '';
        DOMElements.produkJadiModal.show();
    };

    const populateCatatanHasilForm = (catatanHasil, jadwalProduksis) => {
        DOMElements.catatanHasilModalLabel.textContent = catatanHasil ? 'Edit Catatan Hasil Produksi' : 'Catat Hasil Produksi';
        DOMElements.catatanHasilId.value = catatanHasil ? catatanHasil.id : '';
        DOMElements.catatanHasilTanggalAktual.value = catatanHasil ? catatanHasil.tanggal_produksi_aktual : '';
        DOMElements.catatanHasilJumlah.value = catatanHasil ? catatanHasil.jumlah_dihasilkan : '';
        DOMElements.catatanHasilKualitas.value = catatanHasil ? catatanHasil.kualitas_hasil : 'Baik';
        DOMElements.catatanHasilKadaluarsa.value = catatanHasil ? catatanHasil.tanggal_kadaluarsa : '';
        DOMElements.catatanHasilCatatan.value = catatanHasil ? catatanHasil.catatan_tambahan : '';

        DOMElements.catatanHasilJadwalId.innerHTML = '<option value="">Pilih Batch Produksi</option>';
        jadwalProduksis.forEach(jadwal => {
            const option = document.createElement('option');
            option.value = jadwal.id;
            option.textContent = `${jadwal.batch_produksi} (${jadwal.produkJadiNama})`;
            if (catatanHasil && catatanHasil.jadwal_produksi_id === jadwal.id) {
                option.selected = true;
            }
            DOMElements.catatanHasilJadwalId.appendChild(option);
        });

        // Disable dropdown jika mode edit atau jadwal sudah dipilih
        DOMElements.catatanHasilJadwalId.disabled = !!catatanHasil;

        DOMElements.catatanHasilModal.show();
    };

    return {
        DOMElements,
        showAlert,
        renderJadwalProduksis,
        populateJadwalForm,
        renderResepProduksis,
        populateResepForm,
        addBahanBakuRow, // Expose for dynamic adding
        renderBahanBakus,
        populateBahanBakuForm,
        renderProdukJadis,
        populateProdukJadiForm,
        renderCatatanHasilProduksis,
        populateCatatanHasilForm,
        renderKebutuhanBahanBaku,
    };
})();