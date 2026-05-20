// js/model.js

const AppModel = (() => {
    // Fungsi utilitas untuk generate ID unik
    const generateId = () => Date.now().toString(36) + Math.random().toString(36).substr(2);

    // Fungsi untuk menyimpan data ke localStorage
    const saveData = (key, data) => {
        localStorage.setItem(key, JSON.stringify(data));
    };

    // Fungsi untuk mengambil data dari localStorage
    const getData = (key) => {
        const data = localStorage.getItem(key);
        return data ? JSON.parse(data) : [];
    };

    // --- Data Inisialisasi (Dummy Data) ---
    let bahanBakus = getData('bahanBakus') || [
        { id: generateId(), nama_bahan: 'Jahe Merah', satuan_utama: 'kg', stok_saat_ini: 50.00 },
        { id: generateId(), nama_bahan: 'Kunyit', satuan_utama: 'kg', stok_saat_ini: 75.00 },
        { id: generateId(), nama_bahan: 'Gula Aren', satuan_utama: 'kg', stok_saat_ini: 100.00 },
        { id: generateId(), nama_bahan: 'Air Bersih', satuan_utama: 'liter', stok_saat_ini: 500.00 },
        { id: generateId(), nama_bahan: 'Kencur', satuan_utama: 'kg', stok_saat_ini: 30.00 },
        { id: generateId(), nama_bahan: 'Asam Jawa', satuan_utama: 'kg', stok_saat_ini: 20.00 },
    ];
    saveData('bahanBakus', bahanBakus);

    let produkJadis = getData('produkJadis') || [
        { id: generateId(), nama_produk: 'Jamu Kunyit Asam', deskripsi: 'Minuman tradisional untuk kesehatan wanita', satuan_produksi: 'botol' },
        { id: generateId(), nama_produk: 'Jamu Jahe Merah Hangat', deskripsi: 'Minuman penghangat badan dan peningkat imun', satuan_produksi: 'sachet' },
    ];
    saveData('produkJadis', produkJadis);

    // Struktur Resep: { id, produk_jadi_id, nama_resep, instruksi, bahan_baku: [{bahan_baku_id, jumlah_dibutuhkan, satuan}] }
    let resepProduksis = getData('resepProduksis') || [];
    if (resepProduksis.length === 0) { // Hanya inisialisasi jika kosong
        const kunyitAsamProd = produkJadis.find(p => p.nama_produk === 'Jamu Kunyit Asam');
        const jaheMerahProd = produkJadis.find(p => p.nama_produk === 'Jamu Jahe Merah Hangat');

        const kunyitBb = bahanBakus.find(b => b.nama_bahan === 'Kunyit');
        const asamJawaBb = bahanBakus.find(b => b.nama_bahan === 'Asam Jawa');
        const gulaArenBb = bahanBakus.find(b => b.nama_bahan === 'Gula Aren');
        const airBb = bahanBakus.find(b => b.nama_bahan === 'Air Bersih');
        const jaheBb = bahanBakus.find(b => b.nama_bahan === 'Jahe Merah');
        const kencurBb = bahanBakus.find(b => b.nama_bahan === 'Kencur');

        if (kunyitAsamProd && kunyitBb && asamJawaBb && gulaArenBb && airBb) {
            resepProduksis.push({
                id: generateId(),
                produk_jadi_id: kunyitAsamProd.id,
                nama_resep: 'Resep Kunyit Asam Standar',
                instruksi: 'Rebus kunyit, asam jawa, dan gula aren. Saring dan dinginkan.',
                bahan_baku: [
                    { bahan_baku_id: kunyitBb.id, jumlah_dibutuhkan: 0.5, satuan: 'kg' },
                    { bahan_baku_id: asamJawaBb.id, jumlah_dibutuhkan: 0.1, satuan: 'kg' },
                    { bahan_baku_id: gulaArenBb.id, jumlah_dibutuhkan: 0.2, satuan: 'kg' },
                    { bahan_baku_id: airBb.id, jumlah_dibutuhkan: 5.0, satuan: 'liter' },
                ]
            });
        }
        if (jaheMerahProd && jaheBb && gulaArenBb && kencurBb && airBb) {
            resepProduksis.push({
                id: generateId(),
                produk_jadi_id: jaheMerahProd.id,
                nama_resep: 'Resep Jahe Merah Kuat',
                instruksi: 'Rebus jahe merah dan gula aren. Tambahkan sedikit kencur untuk aroma.',
                bahan_baku: [
                    { bahan_baku_id: jaheBb.id, jumlah_dibutuhkan: 0.3, satuan: 'kg' },
                    { bahan_baku_id: gulaArenBb.id, jumlah_dibutuhkan: 0.15, satuan: 'kg' },
                    { bahan_baku_id: kencurBb.id, jumlah_dibutuhkan: 0.05, satuan: 'kg' },
                    { bahan_baku_id: airBb.id, jumlah_dibutuhkan: 3.0, satuan: 'liter' },
                ]
            });
        }
        saveData('resepProduksis', resepProduksis);
    }


    let jadwalProduksis = getData('jadwalProduksis') || [];
    if (jadwalProduksis.length === 0) { // Hanya inisialisasi jika kosong
        const kunyitAsamProd = produkJadis.find(p => p.nama_produk === 'Jamu Kunyit Asam');
        const resepKunyitAsam = resepProduksis.find(r => r.nama_resep === 'Resep Kunyit Asam Standar');
        if (kunyitAsamProd && resepKunyitAsam) {
            jadwalProduksis.push({
                id: generateId(),
                batch_produksi: 'BATCH-KA-20240501',
                produk_jadi_id: kunyitAsamProd.id,
                resep_id: resepKunyitAsam.id,
                tanggal_mulai_produksi: '2024-05-01',
                tanggal_selesai_target: '2024-05-03',
                jumlah_target: 100.00,
                status_produksi: 'Berjalan',
                catatan: 'Produksi batch pertama Kunyit Asam.',
            });
        }
        saveData('jadwalProduksis', jadwalProduksis);
    }

    let catatanHasilProduksis = getData('catatanHasilProduksis') || [];
    if (catatanHasilProduksis.length === 0) {
        const jadwalKa = jadwalProduksis.find(j => j.batch_produksi === 'BATCH-KA-20240501');
        if (jadwalKa) {
            catatanHasilProduksis.push({
                id: generateId(),
                jadwal_produksi_id: jadwalKa.id,
                tanggal_produksi_aktual: '2024-05-03',
                jumlah_dihasilkan: 98.50,
                kualitas_hasil: 'Baik',
                tanggal_kadaluarsa: '2024-11-03',
                catatan_tambahan: 'Ada sedikit sisa di dasar, hasil bagus.',
            });
        }
        saveData('catatanHasilProduksis', catatanHasilProduksis);
    }


    // --- Generic CRUD Operations ---
    const getAll = (key) => getData(key);
    const getById = (key, id) => getData(key).find(item => item.id === id);

    const add = (key, newItem) => {
        newItem.id = generateId();
        const items = getData(key);
        items.push(newItem);
        saveData(key, items);
        return newItem;
    };

    const update = (key, id, updatedItem) => {
        let items = getData(key);
        const index = items.findIndex(item => item.id === id);
        if (index > -1) {
            items[index] = { ...items[index], ...updatedItem, id: id }; // Ensure ID is preserved
            saveData(key, items);
            return items[index];
        }
        return null;
    };

    const remove = (key, id) => {
        let items = getData(key);
        const initialLength = items.length;
        items = items.filter(item => item.id !== id);
        saveData(key, items);
        return items.length < initialLength; // Return true if item was removed
    };

    // --- Specific Business Logic (Model methods) ---

    // Mengambil semua resep dengan detail produk jadi dan bahan baku
    const getAllResepProduksisDetailed = () => {
        return getData('resepProduksis').map(resep => {
            const produkJadi = getById('produkJadis', resep.produk_jadi_id);
            const bahanBakuDetails = resep.bahan_baku.map(rb => {
                const bb = getById('bahanBakus', rb.bahan_baku_id);
                return { ...rb, nama_bahan: bb ? bb.nama_bahan : 'Unknown' };
            });
            return { ...resep, produkJadiNama: produkJadi ? produkJadi.nama_produk : 'Unknown', bahan_baku_details: bahanBakuDetails };
        });
    };

    // Mengambil semua jadwal produksi dengan detail produk jadi dan resep
    const getAllJadwalProduksisDetailed = () => {
        return getData('jadwalProduksis').map(jadwal => {
            const produkJadi = getById('produkJadis', jadwal.produk_jadi_id);
            const resep = getById('resepProduksis', jadwal.resep_id);
            const catatanHasil = getById('catatanHasilProduksis', jadwal.catatan_hasil_id); // Asumsi ada catatan_hasil_id di jadwal

            return {
                ...jadwal,
                produkJadiNama: produkJadi ? produkJadi.nama_produk : 'Unknown',
                resepNama: resep ? resep.nama_resep : 'Unknown',
                catatanHasil: catatanHasil || null // Include catatan hasil if exists
            };
        }).sort((a, b) => new Date(b.tanggal_mulai_produksi) - new Date(a.tanggal_mulai_produksi));
    };

    // Mengambil detail jadwal produksi beserta kebutuhan bahan baku
    const getJadwalProduksiWithKebutuhan = (jadwalId) => {
        const jadwal = getById('jadwalProduksis', jadwalId);
        if (!jadwal) return null;

        const produkJadi = getById('produkJadis', jadwal.produk_jadi_id);
        const resep = getById('resepProduksis', jadwal.resep_id);

        if (!resep) return null;

        const kebutuhanBahanBaku = resep.bahan_baku.map(rb => {
            const bahanBaku = getById('bahanBakus', rb.bahan_baku_id);
            const jumlahDibutuhkan = rb.jumlah_dibutuhkan * jadwal.jumlah_target;
            const stokSaatIni = bahanBaku ? bahanBaku.stok_saat_ini : 0;
            const statusKetersediaan = stokSaatIni >= jumlahDibutuhkan ? 'Tersedia' : 'Kurang';
            return {
                nama_bahan: bahanBaku ? bahanBaku.nama_bahan : 'Unknown',
                jumlah_dibutuhkan: jumlahDibutuhkan.toFixed(2),
                satuan: rb.satuan,
                stok_saat_ini: stokSaatIni.toFixed(2),
                status_ketersediaan: statusKetersediaan,
            };
        });

        return {
            ...jadwal,
            produkJadiNama: produkJadi ? produkJadi.nama_produk : 'Unknown',
            resepNama: resep.nama_resep,
            kebutuhan_bahan_baku: kebutuhanBahanBaku
        };
    };

    // Mengambil semua catatan hasil produksi dengan detail jadwal dan produk jadi
    const getAllCatatanHasilProduksisDetailed = () => {
        return getData('catatanHasilProduksis').map(catatan => {
            const jadwal = getById('jadwalProduksis', catatan.jadwal_produksi_id);
            const produkJadiNama = jadwal ? (getById('produkJadis', jadwal.produk_jadi_id)?.nama_produk || 'Unknown') : 'Unknown';
            const batchProduksi = jadwal ? jadwal.batch_produksi : 'Unknown';
            return {
                ...catatan,
                batch_produksi: batchProduksi,
                produk_jadi_nama: produkJadiNama,
            };
        }).sort((a, b) => new Date(b.tanggal_produksi_aktual) - new Date(a.tanggal_produksi_aktual));
    };

    // Update stok bahan baku setelah mencatat hasil produksi
    const updateStokBahanBaku = (jadwalId, jumlahDihasilkan) => {
        const jadwal = getById('jadwalProduksis', jadwalId);
        if (!jadwal) return false;

        const resep = getById('resepProduksis', jadwal.resep_id);
        if (!resep) return false;

        let bahanBakusUpdated = getData('bahanBakus');

        resep.bahan_baku.forEach(rb => {
            const index = bahanBakusUpdated.findIndex(bb => bb.id === rb.bahan_baku_id);
            if (index > -1) {
                const jumlahTerpakai = (rb.jumlah_dibutuhkan / jadwal.jumlah_target) * jumlahDihasilkan; // Perhitungan proporsional
                bahanBakusUpdated[index].stok_saat_ini -= jumlahTerpakai;
                if (bahanBakusUpdated[index].stok_saat_ini < 0) bahanBakusUpdated[index].stok_saat_ini = 0; // Pastikan tidak minus
            }
        });
        saveData('bahanBakus', bahanBakusUpdated);
        return true;
    };


    return {
        // Generic CRUD
        getBahanBakus: () => getAll('bahanBakus'),
        addBahanBaku: (data) => add('bahanBakus', data),
        updateBahanBaku: (id, data) => update('bahanBakus', id, data),
        deleteBahanBaku: (id) => remove('bahanBakus', id),
        getBahanBakuById: (id) => getById('bahanBakus', id),

        getProdukJadis: () => getAll('produkJadis'),
        addProdukJadi: (data) => add('produkJadis', data),
        updateProdukJadi: (id, data) => update('produkJadis', id, data),
        deleteProdukJadi: (id) => remove('produkJadis', id),
        getProdukJadiById: (id) => getById('produkJadis', id),

        getResepProduksis: () => getAllResepProduksisDetailed(),
        addResepProduksi: (data) => add('resepProduksis', data),
        updateResepProduksi: (id, data) => update('resepProduksis', id, data),
        deleteResepProduksi: (id) => remove('resepProduksis', id),
        getResepProduksiById: (id) => getById('resepProduksis', id), // Untuk internal data resep

        getJadwalProduksis: () => getAllJadwalProduksisDetailed(),
        addJadwalProduksi: (data) => add('jadwalProduksis', data),
        updateJadwalProduksi: (id, data) => update('jadwalProduksis', id, data),
        deleteJadwalProduksi: (id) => remove('jadwalProduksis', id),
        getJadwalProduksiById: (id) => getById('jadwalProduksis', id), // Untuk internal data jadwal

        getCatatanHasilProduksis: () => getAllCatatanHasilProduksisDetailed(),
        addCatatanHasilProduksi: (data) => {
            const newCatatan = add('catatanHasilProduksis', data);
            // Link catatan_hasil_id ke jadwal produksi
            update('jadwalProduksis', newCatatan.jadwal_produksi_id, { catatan_hasil_id: newCatatan.id });
            // Update stok bahan baku
            updateStokBahanBaku(newCatatan.jadwal_produksi_id, newCatatan.jumlah_dihasilkan);
            return newCatatan;
        },
        updateCatatanHasilProduksi: (id, data) => update('catatanHasilProduksis', id, data),
        deleteCatatanHasilProduksi: (id) => {
            const catatan = getById('catatanHasilProduksis', id);
            if (catatan) {
                // Hapus link dari jadwal
                update('jadwalProduksis', catatan.jadwal_produksi_id, { catatan_hasil_id: null });
            }
            return remove('catatanHasilProduksis', id);
        },
        getCatatanHasilProduksiById: (id) => getById('catatanHasilProduksis', id),

        // Specific Business Logic
        getJadwalProduksiWithKebutuhan: getJadwalProduksiWithKebutuhan,
        getJadwalProduksiWithoutCatatan: () => {
            return getData('jadwalProduksis').filter(j => !j.catatan_hasil_id && j.status_produksi === 'Selesai')
                .map(j => ({
                    id: j.id,
                    batch_produksi: j.batch_produksi,
                    produkJadiNama: getById('produkJadis', j.produk_jadi_id)?.nama_produk || 'Unknown'
                }));
        }
    };
})();