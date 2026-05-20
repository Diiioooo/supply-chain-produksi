<?php
header('Content-Type: application/json');
// Sesuaikan path ke file config database Anda
// Pastikan path ini benar dari lokasi file api_jadwal.php
include '../login_project/config.php'; 

// Cek koneksi
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal: ' . $conn->connect_error]);
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$request_method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
    case 'read':
        getJadwalProduksi($conn);
        break;
    case 'read_single':
        getSingleJadwal($conn);
        break;
    case 'create':
        // Hanya izinkan metode POST untuk create
        if ($request_method === 'POST') {
            createJadwalProduksi($conn);
        } else {
            echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan']);
        }
        break;
    case 'update':
         // Hanya izinkan metode POST untuk update (atau PUT)
        if ($request_method === 'POST') {
            updateJadwalProduksi($conn);
        } else {
            echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan']);
        }
        break;
    case 'delete':
        // Hanya izinkan metode POST untuk delete (demi keamanan)
        if ($request_method === 'POST') {
            deleteJadwalProduksi($conn);
        } else {
            echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan']);
        }
        break;
    case 'get_resep':
        getResepOptions($conn);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
        break;
}

function getJadwalProduksi($conn) {
    $query = "SELECT 
                jp.id_produksi, jp.tanggal_produksi, jp.tanggal_selesai, 
                jp.jumlah_produksi, jp.status_produksi, dj.nama_jamu
              FROM jadwal_produksi jp
              JOIN deskripsi_jamu dj ON jp.id_d_jamu = dj.id_d_jamu
              ORDER BY jp.id_produksi ASC";
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
}

function getSingleJadwal($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id === 0) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
        return;
    }
    $stmt = $conn->prepare("SELECT id_produksi, id_d_jamu, tanggal_produksi, tanggal_selesai, jumlah_produksi, status_produksi FROM jadwal_produksi WHERE id_produksi = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    echo json_encode($data);
    $stmt->close();
}

function getResepOptions($conn) {
    $query = "SELECT id_d_jamu, nama_jamu FROM deskripsi_jamu ORDER BY nama_jamu ASC";
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
}

function createJadwalProduksi($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    // ... (validasi data)
    $stmt = $conn->prepare("INSERT INTO jadwal_produksi (id_d_jamu, tanggal_produksi, tanggal_selesai, jumlah_produksi, status_produksi) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issis", $data['resep_id'], $data['tanggal_mulai_produksi'], $data['tanggal_selesai_target'], $data['jumlah_target'], $data['status_produksi']);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Jadwal berhasil dibuat!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal membuat jadwal: ' . $stmt->error]);
    }
    $stmt->close();
}

function updateJadwalProduksi($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? intval($data['id']) : 0;
    // ... (validasi data lainnya)
    if ($id === 0) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid untuk update.']);
        return;
    }
    $stmt = $conn->prepare("UPDATE jadwal_produksi SET id_d_jamu=?, tanggal_produksi=?, tanggal_selesai=?, jumlah_produksi=?, status_produksi=? WHERE id_produksi=?");
    $stmt->bind_param("issisi", $data['resep_id'], $data['tanggal_mulai_produksi'], $data['tanggal_selesai_target'], $data['jumlah_target'], $data['status_produksi'], $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Jadwal berhasil diperbarui!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui jadwal: ' . $stmt->error]);
    }
    $stmt->close();
}

function deleteJadwalProduksi($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? intval($data['id']) : 0;
     if ($id === 0) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid untuk dihapus.']);
        return;
    }
    $stmt = $conn->prepare("DELETE FROM jadwal_produksi WHERE id_produksi = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Jadwal berhasil dihapus!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus jadwal: ' . $stmt->error]);
    }
    $stmt->close();
}

mysqli_close($conn);
?>