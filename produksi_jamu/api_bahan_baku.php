<?php

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = ''; // Kosongkan jika XAMPP Anda tidak menggunakan password
$dbName = 'jamuuu'; // Pastikan ini adalah nama database Anda
// ===================================================================

// Membuat koneksi baru
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

// Mengaktifkan laporan error untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

// Cek koneksi
if ($conn->connect_error) {
    echo json_encode([
        'success' => false, 
        'message' => 'KONEKSI DATABASE GAGAL: ' . $conn->connect_error . '. Periksa kembali detail koneksi di bagian atas file api_bahan_baku.php.'
    ]);
    exit();
}


$action = isset($_GET['action']) ? $_GET['action'] : '';
$request_method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
    case 'read': getBahanBaku($conn); break;
    case 'read_single': getSingleBahanBaku($conn); break;
    case 'create': if ($request_method === 'POST') createBahanBaku($conn); break;
    case 'update': if ($request_method === 'POST') updateBahanBaku($conn); break;
    case 'delete': if ($request_method === 'POST') deleteBahanBaku($conn); break;
    default: echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']); break;
}

function getBahanBaku($conn) {
    $result = $conn->query("SELECT id_b_k, nama_bahan_baku, satuan, sisa_bahan_baku FROM bahan_baku_jamu ORDER BY id_b_k ASC");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
}

function getSingleBahanBaku($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $stmt = $conn->prepare("SELECT id_b_k, nama_bahan_baku, satuan, sisa_bahan_baku FROM bahan_baku_jamu WHERE id_b_k = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    echo json_encode($result->fetch_assoc());
    $stmt->close();
}

function createBahanBaku($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("INSERT INTO bahan_baku_jamu (nama_bahan_baku, satuan, sisa_bahan_baku) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $data['nama_bahan'], $data['satuan_utama'], $data['stok_saat_ini']);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Bahan baku berhasil ditambahkan!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan data: ' . $stmt->error]);
    }
    $stmt->close();
}

function updateBahanBaku($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    $stmt = $conn->prepare("UPDATE bahan_baku_jamu SET nama_bahan_baku = ?, satuan = ?, sisa_bahan_baku = ? WHERE id_b_k = ?");
    $stmt->bind_param("ssdi", $data['nama_bahan'], $data['satuan_utama'], $data['stok_saat_ini'], $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Bahan baku berhasil diperbarui!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data: ' . $stmt->error]);
    }
    $stmt->close();
}

function deleteBahanBaku($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    $stmt = $conn->prepare("DELETE FROM bahan_baku_jamu WHERE id_b_k = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Bahan baku berhasil dihapus!']);
    } else {
        if ($conn->errno == 1451) {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus: Bahan baku ini digunakan di dalam resep.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus data: ' . $stmt->error]);
        }
    }
    $stmt->close();
}

$conn->close();
?>