// js/controller.js

// Umum: Fungsi untuk mengurai data formulir
const getFormData = (formId) => {
    const form = document.getElementById(formId);
    const formData = new FormData(form);
    const data = {};
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    return data;
};

// --- Bahan Baku Controller ---
const BahanBakuController = (() => {
    const init = () => {
        const bahanBakus = AppModel.getBahanBakus();
        AppView.renderBahanBakus(bahanBakus, BahanBakuController);

        // Event Listener untuk form submit
        AppView.DOMElements.bahanBakuForm.onsubmit = (e) => {
            e.preventDefault();
            const data = getFormData('bahanBakuForm');
            if (data.id) {
                // Update
                AppModel.updateBahanBaku(data.id, data);
                AppView.showAlert('Bahan baku berhasil diperbarui!', 'success');
            } else {
                // Add
                AppModel.addBahanBaku(data);
                AppView.showAlert('Bahan baku berhasil ditambahkan!', 'success');
            }
            AppView.DOMElements.bahanBakuModal.hide();
            init(); // Render ulang tabel
        };
    };

    const showCreateForm = () => {
        AppView.DOMElements.bahanBakuForm.reset();
        AppView.populateBahanBakuForm(null);
    };

    const showEditForm = (id) => {
        const bahanBaku = AppModel.getBahanBakuById(id);
        AppView.populateBahanBakuForm(bahanBaku);
    };

    const remove = (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus bahan baku ini?')) {
            if (AppModel.deleteBahanBaku(id)) {
                AppView.showAlert('Bahan baku berhasil dihapus!', 'success');
                init();
            } else {
                AppView.showAlert('Gagal menghapus bahan baku.', 'danger');
            }
        }
    };

    return {
        init,
        showCreateForm,
        showEditForm,
        delete: remove,
    };
})();

// --- Produk Jadi Controller ---
const ProdukJadiController = (() => {
    const init = () => {
        const produkJadis = AppModel.getProdukJadis();
        AppView.renderProdukJadis(produkJadis, ProdukJadiController);

        AppView.DOMElements.produkJadiForm.onsubmit = (e) => {
            e.preventDefault();
            const data = getFormData('produkJadiForm');
            if (data.id) {
                AppModel.updateProdukJadi(data.id, data);
                AppView.showAlert('Produk jadi berhasil diperbarui!', 'success');
            } else {
                AppModel.addProdukJadi(data);
                AppView.showAlert('Produk jadi berhasil ditambahkan!', 'success');
            }
            AppView.DOMElements.produkJadiModal.hide();
            init();
        };
    };

    const showCreateForm = () => {
        AppView.DOMElements.produkJadiForm.reset();
        AppView.populateProdukJadiForm(null);
    };

    const showEditForm = (id) => {
        const produkJadi = AppModel.getProdukJadiById(id);
        AppView.populateProdukJadiForm(produkJadi);
    };

    const remove = (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus produk jadi ini?')) {
            if (AppModel.deleteProdukJadi(id)) {
                AppView.showAlert('Produk jadi berhasil dihapus!', 'success');
                init();
            } else {
                AppView.showAlert('Gagal menghapus produk jadi.', 'danger');
            }
        }
    };

    return {
        init,
        showCreateForm,
        showEditForm,
        delete: remove,
    };
})();

// --- Resep Produksi Controller ---
const ResepProduksiController = (() => {
    let bahanBakuCounter = 0; // Untuk ID unik input bahan baku

    const init = () => {
        const resepProduksis = AppModel.getResepProduksis();
        AppView.renderResepProduksis(resepProduksis, ResepProduksiController);

        AppView.DOMElements.resepProduksiForm.onsubmit = (e) => {
            e.preventDefault();
            const form = AppView.DOMElements.resepProduksiForm;
            const resepId = form.elements['id'].value;
            const produkJadiId = form.elements['produk_jadi_id'].value;
            const namaResep = form.elements['nama_resep'].value;
            const instruksi = form.elements['instruksi'].value;

            const bahanBakuInputs = form.querySelectorAll('#resepBahanBakuContainer .row');
            const bahanBakuData = [];
            let isValid = true;
            bahanBakuInputs.forEach(row => {
                const idInput = row.querySelector('[name^="bahan_baku"][name$="[id]"]');
                const jumlahInput = row.querySelector('[name^="bahan_baku"][name$="[jumlah]"]');
                const satuanInput = row.querySelector('[name^="bahan_baku"][name$="[satuan]"]');

                if (!idInput.value || !jumlahInput.value || !satuanInput.value || parseFloat(jumlahInput.value) <= 0) {
                    AppView.showAlert('Data bahan baku tidak lengkap atau jumlah tidak valid.', 'danger');
                    isValid = false;
                    return;
                }
                bahanBakuData.push({
                    bahan_baku_id: idInput.value,
                    jumlah_dibutuhkan: parseFloat(jumlahInput.value),
                    satuan: satuanInput.value,
                });
            });

            if (!isValid) return;

            const resepData = {
                produk_jadi_id: produkJadiId,
                nama_resep: namaResep,
                instruksi: instruksi,
                bahan_baku: bahanBakuData, // Simpan array bahan baku langsung di resep
            };

            if (resepId) {
                // Update
                AppModel.updateResepProduksi(resepId, resepData);
                AppView.showAlert('Resep produksi berhasil diperbarui!', 'success');
            } else {
                // Add
                AppModel.addResepProduksi(resepData);
                AppView.showAlert('Resep produksi berhasil ditambahkan!', 'success');
            }
            AppView.DOMElements.resepProduksiModal.hide();
            init();
        };

        AppView.DOMElements.addResepBahanBakuBtn.onclick = () => {
            const bahanBakus = AppModel.getBahanBakus();
            AppView.addBahanBakuRow(bahanBakuCounter++, {}, bahanBakus);
             // Show remove button for all rows
            AppView.DOMElements.resepBahanBakuContainer.querySelectorAll('.remove-resep-bahan-baku').forEach(btn => btn.style.display = 'inline-block');
        };

        // Event listener untuk menghapus baris bahan baku
        AppView.DOMElements.resepBahanBakuContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-resep-bahan-baku')) {
                if (AppView.DOMElements.resepBahanBakuContainer.querySelectorAll('.row').length > 1) {
                    e.target.closest('.row').remove();
                }
                // Hide remove button if only one row left
                if (AppView.DOMElements.resepBahanBakuContainer.querySelectorAll('.row').length === 1) {
                    AppView.DOMElements.resepBahanBakuContainer.querySelector('.remove-resep-bahan-baku').style.display = 'none';
                }
            }
        });
    };

    const showCreateForm = () => {
        AppView.DOMElements.resepProduksiForm.reset();
        bahanBakuCounter = 0; // Reset counter
        const produkJadis = AppModel.getProdukJadis();
        const bahanBakus = AppModel.getBahanBakus();
        AppView.populateResepForm(null, produkJadis, bahanBakus);
    };

    const showEditForm = (id) => {
        const resep = AppModel.getResepProduksiById(id); // Ambil resep mentah dari model
        const produkJadis = AppModel.getProdukJadis();
        const bahanBakus = AppModel.getBahanBakus();
        bahanBakuCounter = resep.bahan_baku.length; // Set counter sesuai jumlah bahan baku yang ada
        AppView.populateResepForm(resep, produkJadis, bahanBakus);
    };

    const showDetail = (id) => {
        const resep = AppModel.getResepProduksiById(id);
        if (!resep) {
            AppView.showAlert('Resep tidak ditemukan!', 'danger');
            return;
        }

        const produkJadi = AppModel.getProdukJadiById(resep.produk_jadi_id);
        const modalBody = `
            <div class="row mb-2">
                <div class="col-md-4"><strong>Produk Jadi:</strong></div>
                <div class="col-md-8">${produkJadi ? produkJadi.nama_produk : 'N/A'}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-4"><strong>Nama Resep:</strong></div>
                <div class="col-md-8">${resep.nama_resep}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-4"><strong>Instruksi:</strong></div>
                <div class="col-md-8">${resep.instruksi ? resep.instruksi.replace(/\n/g, '<br>') : '-'}</div>
            </div>
            <h6 class="mt-4">Bahan Baku yang Dibutuhkan:</h6>
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Bahan Baku</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    ${resep.bahan_baku.map(bb => {
                        const bahanBakuDetail = AppModel.getBahanBakuById(bb.bahan_baku_id);
                        return `<tr>
                            <td>${bahanBakuDetail ? bahanBakuDetail.nama_bahan : 'Unknown'}</td>
                            <td>${bb.jumlah_dibutuhkan}</td>
                            <td>${bb.satuan}</td>
                        </tr>`;
                    }).join('')}
                </tbody>
            </table>
        `;
        AppView.DOMElements.resepModalLabel.textContent = `Detail Resep: ${resep.nama_resep}`;
        AppView.DOMElements.resepProduksiModal.querySelector('.modal-body').innerHTML = modalBody;
        AppView.DOMElements.resepProduksiModal.show();
    };


    const remove = (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus resep ini?')) {
            if (AppModel.deleteResepProduksi(id)) {
                AppView.showAlert('Resep produksi berhasil dihapus!', 'success');
                init();
            } else {
                AppView.showAlert('Gagal menghapus resep produksi.', 'danger');
            }
        }
    };

    return {
        init,
        showCreateForm,
        showEditForm,
        showDetail,
        delete: remove,
    };
})();

// --- Jadwal Produksi Controller ---
const JadwalProduksiController = (() => {
    const init = () => {
        const jadwalProduksis = AppModel.getJadwalProduksis();
        AppView.renderJadwalProduksis(jadwalProduksis, JadwalProduksiController);

        AppView.DOMElements.jadwalProduksiForm.onsubmit = (e) => {
            e.preventDefault();
            const data = getFormData('jadwalProduksiForm');
            if (data.id) {
                AppModel.updateJadwalProduksi(data.id, data);
                AppView.showAlert('Jadwal produksi berhasil diperbarui!', 'success');
            } else {
                AppModel.addJadwalProduksi(data);
                AppView.showAlert('Jadwal produksi berhasil ditambahkan!', 'success');
            }
            AppView.DOMElements.jadwalProduksiModal.hide();
            init();
        };
    };

    const showCreateForm = () => {
        AppView.DOMElements.jadwalProduksiForm.reset();
        const produkJadis = AppModel.getProdukJadis();
        const resepProduksis = AppModel.getResepProduksis(); // Ambil resep lengkap
        AppView.populateJadwalForm(null, produkJadis, resepProduksis);
    };

    const showEditForm = (id) => {
        const jadwal = AppModel.getJadwalProduksiById(id);
        const produkJadis = AppModel.getProdukJadis();
        const resepProduksis = AppModel.getResepProduksis();
        AppView.populateJadwalForm(jadwal, produkJadis, resepProduksis);
    };

    const showDetail = (id) => {
        const jadwalDetail = AppModel.getJadwalProduksiWithKebutuhan(id);
        if (jadwalDetail) {
            AppView.renderKebutuhanBahanBaku(jadwalDetail);
        } else {
            AppView.showAlert('Detail jadwal tidak ditemukan!', 'danger');
        }
    };

    const remove = (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus jadwal produksi ini?')) {
            if (AppModel.deleteJadwalProduksi(id)) {
                AppView.showAlert('Jadwal produksi berhasil dihapus!', 'success');
                init();
            } else {
                AppView.showAlert('Gagal menghapus jadwal produksi.', 'danger');
            }
        }
    };

    return {
        init,
        showCreateForm,
        showEditForm,
        showDetail,
        delete: remove,
    };
})();

// --- Catatan Hasil Produksi Controller ---
const CatatanHasilProduksiController = (() => {
    const init = () => {
        const catatanHasil = AppModel.getCatatanHasilProduksis();
        AppView.renderCatatanHasilProduksis(catatanHasil, CatatanHasilProduksiController);

        AppView.DOMElements.catatanHasilForm.onsubmit = (e) => {
            e.preventDefault();
            const data = getFormData('catatanHasilForm');
            // Konversi tipe data numerik
            data.jumlah_dihasilkan = parseFloat(data.jumlah_dihasilkan);

            if (data.id) {
                AppModel.updateCatatanHasilProduksi(data.id, data);
                AppView.showAlert('Catatan hasil produksi berhasil diperbarui!', 'success');
            } else {
                // Tambahkan validasi unik untuk jadwal_produksi_id jika belum ada di Model
                const existingCatatan = AppModel.getCatatanHasilProduksis().find(ch => ch.jadwal_produksi_id === data.jadwal_produksi_id);
                if (existingCatatan) {
                    AppView.showAlert('Batch produksi ini sudah memiliki catatan hasil.', 'danger');
                    return;
                }
                AppModel.addCatatanHasilProduksi(data);
                AppView.showAlert('Catatan hasil produksi berhasil ditambahkan!', 'success');
            }
            AppView.DOMElements.catatanHasilModal.hide();
            init(); // Render ulang tabel Catatan Hasil
            JadwalProduksiController.init(); // Render ulang tabel Jadwal Produksi (untuk update badge)
        };
    };

    const showCreateForm = () => {
        AppView.DOMElements.catatanHasilForm.reset();
        const jadwalProduksis = AppModel.getJadwalProduksiWithoutCatatan(); // Hanya jadwal yang belum punya catatan
        AppView.populateCatatanHasilForm(null, jadwalProduksis);
    };

    const showEditForm = (id) => {
        const catatanHasil = AppModel.getCatatanHasilProduksiById(id);
        const jadwalProduksis = AppModel.getJadwalProduksiWithoutCatatan(); // Ambil lagi data jadwal
        // Tambahkan jadwal yang sedang diedit ke daftar agar bisa dipilih
        if (catatanHasil) {
            const currentJadwal = AppModel.getJadwalProduksiById(catatanHasil.jadwal_produksi_id);
            if (currentJadwal) {
                jadwalProduksis.push({
                    id: currentJadwal.id,
                    batch_produksi: currentJadwal.batch_produksi,
                    produkJadiNama: AppModel.getProdukJadiById(currentJadwal.produk_jadi_id)?.nama_produk || 'Unknown'
                });
            }
        }
        AppView.populateCatatanHasilForm(catatanHasil, jadwalProduksis);
    };

    const showDetail = (id) => {
        const catatanHasil = AppModel.getCatatanHasilProduksiById(id);
        if (!catatanHasil) {
            AppView.showAlert('Catatan hasil tidak ditemukan!', 'danger');
            return;
        }

        const jadwal = AppModel.getJadwalProduksiById(catatanHasil.jadwal_produksi_id);
        const produkJadi = jadwal ? AppModel.getProdukJadiById(jadwal.produk_jadi_id) : null;

        const modalBody = `
            <div class="row mb-2">
                <div class="col-md-5"><strong>Batch Produksi:</strong></div>
                <div class="col-md-7">${jadwal ? jadwal.batch_produksi : 'N/A'}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-5"><strong>Produk Jadi:</strong></div>
                <div class="col-md-7">${produkJadi ? produkJadi.nama_produk : 'N/A'}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-5"><strong>Tanggal Produksi Aktual:</strong></div>
                <div class="col-md-7">${catatanHasil.tanggal_produksi_aktual}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-5"><strong>Jumlah Dihasilkan:</strong></div>
                <div class="col-md-7">${catatanHasil.jumlah_dihasilkan.toFixed(2)} ${produkJadi ? produkJadi.satuan_produksi : ''}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-5"><strong>Kualitas Hasil:</strong></div>
                <div class="col-md-7"><span class="badge bg-${catatanHasil.kualitas_hasil === 'Baik' ? 'success' : (catatanHasil.kualitas_hasil === 'Cacat' ? 'danger' : 'warning')}">${catatanHasil.kualitas_hasil}</span></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-5"><strong>Tanggal Kadaluarsa:</strong></div>
                <div class="col-md-7">${catatanHasil.tanggal_kadaluarsa || '-'}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-5"><strong>Catatan Tambahan:</strong></div>
                <div class="col-md-7">${catatanHasil.catatan_tambahan || '-'}</div>
            </div>
        `;
        AppView.DOMElements.catatanHasilModalLabel.textContent = `Detail Hasil Produksi: ${jadwal ? jadwal.batch_produksi : 'N/A'}`;
        AppView.DOMElements.catatanHasilModal.querySelector('.modal-body').innerHTML = modalBody;
        AppView.DOMElements.catatanHasilModal.show();
    };

    const remove = (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus catatan hasil produksi ini?')) {
            if (AppModel.deleteCatatanHasilProduksi(id)) {
                AppView.showAlert('Catatan hasil produksi berhasil dihapus!', 'success');
                init();
                JadwalProduksiController.init(); // Perbarui tampilan jadwal juga
            } else {
                AppView.showAlert('Gagal menghapus catatan hasil produksi.', 'danger');
            }
        }
    };

    return {
        init,
        showCreateForm,
        showEditForm,
        showDetail,
        delete: remove,
    };
})();