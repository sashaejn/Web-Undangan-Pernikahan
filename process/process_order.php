<?php
require_once "../config/database.php";

error_reporting(0);
header("Content-Type: application/json");
session_start();

// --- CEK LOGIN ---
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Login diperlukan untuk membuat pesanan."
    ]);
    exit;
}

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "status" => "error",
        "message" => "Metode request tidak valid."
    ]);
    exit;
}

try {
    $conn->beginTransaction();

    $user_id = $_SESSION['user_id'];
    $domain_link = $_POST['domain_link'] ?? "";
    $payment_method = $_POST['payment_method'] ?? "";
    $rekening = $_POST['rekening'] ?? "Tidak ada";

    // ------------ VALIDASI DATA REQUIRED ------------
    // Field yang required di database
    $requiredFields = [
        'tanggal_akad' => 'Tanggal akad nikah harus diisi',
        'nama_pria' => 'Nama mempelai pria harus diisi',
        'nama_wanita' => 'Nama mempelai wanita harus diisi'
    ];

    foreach ($requiredFields as $field => $message) {
        if (empty($_POST[$field])) {
            throw new Exception($message);
        }
    }

    // ------------ INSERT ORDER -----------
    $stmt = $conn->prepare("
        INSERT INTO orders (user_id, payment_status, domain_link, rekening, created_at)
        VALUES (?, 'pending', ?, ?, NOW())
    ");
    $stmt->execute([$user_id, $domain_link, $rekening]);
    $order_id = $conn->lastInsertId();

    // ------------ UPLOAD FOTO ------------
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    function uploadFoto($fileKey, $suffix, $uploadDir) {
        if (!empty($_FILES[$fileKey]['name'])) {
            $ext = pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION);
            $filename = time() . "_{$suffix}." . $ext;
            move_uploaded_file($_FILES[$fileKey]['tmp_name'], $uploadDir . $filename);
            return $filename;
        }
        return 'default_' . $suffix . '.jpg';
    }

    $foto_pria = uploadFoto('foto_pria', 'pria', $uploadDir);
    $foto_wanita = uploadFoto('foto_wanita', 'wanita', $uploadDir);

    // ------------ INSERT PENGANTIN ------------
    $stmt = $conn->prepare("
        INSERT INTO pengantin
        (order_id, nama_pria, nama_wanita, panggilan_pria, panggilan_wanita,
         foto_pria, foto_wanita, tanggal_nikah, lokasi_acara)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $order_id,
        $_POST['nama_pria'],
        $_POST['nama_wanita'],
        $_POST['panggilan_pria'] ?? '',
        $_POST['panggilan_wanita'] ?? '',
        $foto_pria,
        $foto_wanita,
        $_POST['tanggal_akad'] ?? null,
        $_POST['lokasi_akad'] ?? ''
    ]);

    $pengantin_id = $conn->lastInsertId();

    // ------------ INSERT ORANG TUA ------------
    $stmt = $conn->prepare("
        INSERT INTO orangtua
        (pengantin_id, nama_ayah_pria, gelar_ayah_pria, nama_ibu_pria, gelar_ibu_pria,
         nama_ayah_wanita, gelar_ayah_wanita, nama_ibu_wanita, gelar_ibu_wanita)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $pengantin_id,
        $_POST['nama_ayah_pria'] ?? '-',
        $_POST['gelar_ayah_pria'] ?? '',
        $_POST['nama_ibu_pria'] ?? '-',
        $_POST['gelar_ibu_pria'] ?? '',
        $_POST['nama_ayah_wanita'] ?? '-',
        $_POST['gelar_ayah_wanita'] ?? '',
        $_POST['nama_ibu_wanita'] ?? '-',
        $_POST['gelar_ibu_wanita'] ?? '',
    ]);

    // ------------ INSERT ACARA ------------
    // PERBAIKAN: Pastikan tanggal_akad tidak NULL
    $stmt = $conn->prepare("
        INSERT INTO acara
        (order_id, tanggal_akad, waktu_akad, tanggal_resepsi, waktu_resepsi, lokasi_akad, lokasi_resepsi)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $order_id,
        $_POST['tanggal_akad'], // Required, sudah divalidasi di atas
        !empty($_POST['waktu_akad']) ? $_POST['waktu_akad'] : null,
        !empty($_POST['tanggal_resepsi']) ? $_POST['tanggal_resepsi'] : null,
        !empty($_POST['waktu_resepsi']) ? $_POST['waktu_resepsi'] : null,
        $_POST['lokasi_akad'] ?? '-',
        $_POST['lokasi_resepsi'] ?? '-'
    ]);

    $conn->commit();

    echo json_encode([
        "status" => "success",
        "order_id" => $order_id,
        "message" => "Pesanan berhasil dibuat!"
    ]);

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>