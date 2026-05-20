<?php
session_start();
header('Content-Type: application/json');
include '../login_project/config.php'; 

$action = isset($_GET['action']) ? $_GET['action'] : '';
$request_method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
    case 'read':
        getResep($conn);
        break;
    case 'read_single':
        getSingleResep($conn);
        break;
    case 'create':
        if ($request_method === 'POST') createResep($conn);
        break;
    case 'update':
        if ($request_method === 'POST') updateResep($conn);
        break;
    case 'delete':
        if ($request_method === 'POST') deleteResep($conn);
        break;
    case 'get_bahan_baku':
        getBahanBaku($conn);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
        break;
}

function getResep($conn) {
    $query = "SELECT id_d_jamu, nama_jamu, keterangan_jamu FROM deskripsi_jamu ORDER BY id_d_jamu ASC";
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
}

function getBahanBaku($conn) {
    // Sama seperti sebelumnya
    $query = "SELECT id_b_k, nama_bahan_baku FROM bahan_baku_jamu ORDER BY nama_bahan_baku ASC";
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
}

// FUNGSI BARU: Mengambil detail satu resep beserta bahan-bahannya
function getSingleResep($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id === 0) {
        echo json_encode(['success' => false, 'message' => 'ID Resep tidak valid.']);
        return;
    }

    $resep = [];
    // 1. Ambil data utama resep
    $stmt1 = $conn->prepare("SELECT id_d_jamu, nama_jamu, keterangan_jamu FROM deskripsi_jamu WHERE id_d_jamu = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $result1 = $stmt1->get_result();
    $resep['detail'] = $result1->fetch_assoc();

    // 2. Ambil data bahan-bahan yang digunakan
    $stmt2 = $conn->prepare("SELECT rb.id_b_k, rb.jumlah_dibutuhkan, bb.nama_bahan_baku 
                             FROM resep_bahan rb 
                             JOIN bahan_baku_jamu bb ON rb.id_b_k = bb.id_b_k 
                             WHERE rb.id_d_jamu = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $resep['bahan'] = [];
    while($row = $result2->fetch_assoc()){
        $resep['bahan'][] = $row;
    }

    echo json_encode($resep);
    $stmt1->close();
    $stmt2->close();
}

// FUNGSI BARU: Menghapus resep
function deleteResep($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? intval($data['id']) : 0;
     if ($id === 0) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid untuk dihapus.']);
        return;
    }
    // Karena ada ON DELETE CASCADE di database, kita hanya perlu hapus dari tabel induk
    $stmt = $conn->prepare("DELETE FROM deskripsi_jamu WHERE id_d_jamu = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Resep berhasil dihapus!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus resep: ' . $stmt->error]);
    }
    $stmt->close();
}

// FUNGSI BARU: Memperbarui resep
function updateResep($conn) {
    $data = json_decode(file_get_contents('php://input'), true);

    $id_resep = isset($data['id']) ? intval($data['id']) : 0;
    $nama_resep = mysqli_real_escape_string($conn, $data['nama_resep']);
    $instruksi = mysqli_real_escape_string($conn, $data['instruksi']);
    $bahan_baku_list = $data['bahan_baku'];

    if ($id_resep === 0 || empty($nama_resep) || empty($bahan_baku_list)) {
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
        return;
    }

    mysqli_begin_transaction($conn);
    try {
        // 1. Update data utama di deskripsi_jamu
        $stmt1 = $conn->prepare("UPDATE deskripsi_jamu SET nama_jamu = ?, keterangan_jamu = ? WHERE id_d_jamu = ?");
        $stmt1->bind_param("ssi", $nama_resep, $instruksi, $id_resep);
        $stmt1->execute();
        $stmt1->close();

        // 2. Hapus semua bahan baku lama dari resep_bahan
        $stmt2 = $conn->prepare("DELETE FROM resep_bahan WHERE id_d_jamu = ?");
        $stmt2->bind_param("i", $id_resep);
        $stmt2->execute();
        $stmt2->close();

        // 3. Masukkan kembali daftar bahan baku yang baru
        $stmt3 = $conn->prepare("INSERT INTO resep_bahan (id_d_jamu, id_b_k, jumlah_dibutuhkan) VALUES (?, ?, ?)");
        foreach ($bahan_baku_list as $bahan) {
            $id_bahan = intval($bahan['id']);
            $jumlah = intval($bahan['jumlah']);
            $stmt3->bind_param("iii", $id_resep, $id_bahan, $jumlah);
            $stmt3->execute();
        }
        $stmt3->close();

        mysqli_commit($conn);
        echo json_encode(['success' => true, 'message' => 'Resep berhasil diperbarui!']);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui resep: ' . $e->getMessage()]);
    }
}

function createResep($conn) {
    // Fungsi ini tidak berubah dari sebelumnya
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data['nama_resep']) || empty($data['bahan_baku']) || !is_array($data['bahan_baku'])) {
        echo json_encode(['success' => false, 'message' => 'Nama resep dan minimal satu bahan baku wajib diisi.']);
        return;
    }
    $nama_resep = mysqli_real_escape_string($conn, $data['nama_resep']);
    $instruksi = mysqli_real_escape_string($conn, $data['instruksi']);
    $bahan_baku_list = $data['bahan_baku'];
    $id_pengguna = isset($_SESSION['id_pengguna']) ? intval($_SESSION['id_pengguna']) : 0;
    mysqli_begin_transaction($conn);
    try {
        $stmt1 = $conn->prepare("INSERT INTO deskripsi_jamu (nama_jamu, keterangan_jamu, harga_jamu, id_pengguna) VALUES (?, ?, 0, ?)");
        $stmt1->bind_param("ssi", $nama_resep, $instruksi, $id_pengguna);
        $stmt1->execute();
        $id_resep_baru = mysqli_insert_id($conn);
        $stmt2 = $conn->prepare("INSERT INTO resep_bahan (id_d_jamu, id_b_k, jumlah_dibutuhkan) VALUES (?, ?, ?)");
        foreach ($bahan_baku_list as $bahan) {
            $id_bahan = intval($bahan['id']);
            $jumlah = intval($bahan['jumlah']);
            $stmt2->bind_param("iii", $id_resep_baru, $id_bahan, $jumlah);
            $stmt2->execute();
        }
        mysqli_commit($conn);
        echo json_encode(['success' => true, 'message' => 'Resep berhasil disimpan!']);
        $stmt1->close();
        $stmt2->close();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan resep: ' . $e->getMessage()]);
    }
}

mysqli_close($conn);
?>