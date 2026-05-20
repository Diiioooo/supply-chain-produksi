<?php
session_start();
// Menggunakan metode koneksi langsung yang sudah terbukti berhasil
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'jamuuu';
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

header('Content-Type: application/json');
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi GAGAL: ' . $conn->connect_error]);
    exit();
}
if (!isset($_SESSION['id_pengguna'])) {
    echo json_encode(['success' => false, 'message' => 'Sesi tidak valid, silakan login ulang.']);
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'read': getProduk($conn); break;
    case 'read_single': getSingleProduk($conn); break;
    case 'create': createProduk($conn); break;
    case 'update': updateProduk($conn); break;
    case 'delete': deleteProduk($conn); break;
    default: echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']); break;
}

function getProduk($conn) {
    // DIUBAH: Tambahkan 'harga_jamu' dalam query SELECT
    $result = $conn->query("SELECT id_d_jamu, nama_jamu, keterangan_jamu, satuan_produksi, harga_jamu FROM deskripsi_jamu ORDER BY id_d_jamu DESC");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
}

function getSingleProduk($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    // DIUBAH: Tambahkan 'harga_jamu' dalam query SELECT
    $stmt = $conn->prepare("SELECT id_d_jamu, nama_jamu, keterangan_jamu, satuan_produksi, harga_jamu FROM deskripsi_jamu WHERE id_d_jamu = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    echo json_encode($result->fetch_assoc());
    $stmt->close();
}

function createProduk($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id_pengguna = $_SESSION['id_pengguna'];
    
    // DIUBAH: Ambil 'harga_jamu' dari data form, bukan lagi default 0
    $stmt = $conn->prepare("INSERT INTO deskripsi_jamu (nama_jamu, keterangan_jamu, satuan_produksi, harga_jamu, id_pengguna) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdi", $data['nama_produk'], $data['deskripsi'], $data['satuan_produksi'], $data['harga_jamu'], $id_pengguna);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Produk jadi berhasil ditambahkan!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan produk: ' . $stmt->error]);
    }
    $stmt->close();
}

function updateProduk($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    
    // DIUBAH: Tambahkan 'harga_jamu' dalam query UPDATE
    $stmt = $conn->prepare("UPDATE deskripsi_jamu SET nama_jamu = ?, keterangan_jamu = ?, satuan_produksi = ?, harga_jamu = ? WHERE id_d_jamu = ?");
    $stmt->bind_param("sssdi", $data['nama_produk'], $data['deskripsi'], $data['satuan_produksi'], $data['harga_jamu'], $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Produk jadi berhasil diperbarui!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui produk: ' . $stmt->error]);
    }
    $stmt->close();
}

// Fungsi delete tidak perlu diubah
function deleteProduk($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    $stmt = $conn->prepare("DELETE FROM deskripsi_jamu WHERE id_d_jamu = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Produk jadi berhasil dihapus!']);
    } else {
        if ($conn->errno == 1451) {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus: Produk ini digunakan di dalam resep atau jadwal produksi.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus produk: ' . $stmt->error]);
        }
    }
    $stmt->close();
}

$conn->close();
?>