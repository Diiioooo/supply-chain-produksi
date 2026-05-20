<?php
session_start();
// ===================================================================
// PENGATURAN KONEKSI DATABASE LANGSUNG DI SINI
// Ganti nilai di bawah ini agar sesuai dengan pengaturan XAMPP Anda.
// ===================================================================
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = ''; // Kosongkan jika XAMPP Anda tidak menggunakan password
$dbName = 'jamuuu'; // Pastikan ini adalah nama database Anda
// ===================================================================

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

header('Content-Type: application/json');
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi GAGAL: ' . $conn->connect_error]);
    exit();
}
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Produksi') {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'read': getHasilProduksi($conn); break;
    case 'read_single': getSingleHasil($conn); break;
    case 'create': createHasil($conn); break;
    case 'update': updateHasil($conn); break;
    case 'delete': deleteHasil($conn); break;
    case 'get_jadwal': getJadwalAktif($conn); break;
    default: echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']); break;
}

function getJadwalAktif($conn) {
    $query = "SELECT jp.id_produksi, dj.nama_jamu 
              FROM jadwal_produksi jp 
              JOIN deskripsi_jamu dj ON jp.id_d_jamu = dj.id_d_jamu 
              WHERE jp.status_produksi IN ('Berjalan', 'Dijadwalkan', 'Selesai') 
              ORDER BY jp.id_produksi ";
    $result = $conn->query($query);
    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
}

function getHasilProduksi($conn) {
    $query = "SELECT chp.*, dj.nama_jamu 
              FROM catatan_hasil_produksi chp
              JOIN jadwal_produksi jp ON chp.id_produksi = jp.id_produksi
              JOIN deskripsi_jamu dj ON jp.id_d_jamu = dj.id_d_jamu
              ORDER BY chp.id_catatan DESC";
    $result = $conn->query($query);
    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
}

function getSingleHasil($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $stmt = $conn->prepare("SELECT * FROM catatan_hasil_produksi WHERE id_catatan = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    echo json_encode($result->fetch_assoc());
    $stmt->close();
}

function createHasil($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("INSERT INTO catatan_hasil_produksi (id_produksi, tanggal_aktual, jumlah_hasil, kualitas, tanggal_kadaluarsa, catatan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $data['jadwal_produksi_id'], $data['tanggal_produksi_aktual'], $data['jumlah_dihasilkan'], $data['kualitas_hasil'], $data['tanggal_kadaluarsa'], $data['catatan_tambahan']);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Catatan hasil berhasil disimpan!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan: ' . $stmt->error]);
    }
    $stmt->close();
}

function updateHasil($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    $stmt = $conn->prepare("UPDATE catatan_hasil_produksi SET id_produksi=?, tanggal_aktual=?, jumlah_hasil=?, kualitas=?, tanggal_kadaluarsa=?, catatan=? WHERE id_catatan=?");
    $stmt->bind_param("isssssi", $data['jadwal_produksi_id'], $data['tanggal_produksi_aktual'], $data['jumlah_dihasilkan'], $data['kualitas_hasil'], $data['tanggal_kadaluarsa'], $data['catatan_tambahan'], $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Catatan berhasil diperbarui!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui: ' . $stmt->error]);
    }
    $stmt->close();
}

function deleteHasil($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    $stmt = $conn->prepare("DELETE FROM catatan_hasil_produksi WHERE id_catatan = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Catatan berhasil dihapus!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus: ' . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>