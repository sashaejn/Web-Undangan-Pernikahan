<?php
session_start();
header('Content-Type: application/json');
require '../config/database.php';

$response = [];

try {
    // Pastikan request POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Method tidak diizinkan.");
    }

    // Koneksi database
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        throw new Exception("Koneksi database gagal.");
    }

    // Ambil input
    $username = isset($_POST['username']) ? trim($_POST['username']) : "";
    $email = isset($_POST['email']) ? trim($_POST['email']) : "";
    $password = isset($_POST['password']) ? trim($_POST['password']) : "";

    // Validasi dasar
    if ($username === "" || $email === "" || $password === "") {
        throw new Exception("Semua field harus diisi.");
    }

    if (strlen($password) < 6) {
        throw new Exception("Password minimal 6 karakter.");
    }

    // Cek username
    $query = "SELECT user_id FROM users WHERE username = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$username]);

    if ($stmt->rowCount() > 0) {
        throw new Exception("Username sudah digunakan.");
    }

    // Cek email
    $query = "SELECT user_id FROM users WHERE email = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        throw new Exception("Email sudah digunakan.");
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user baru
    $query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')";
    $stmt = $db->prepare($query);

    if ($stmt->execute([$username, $email, $hashed_password])) {
        $response = [
            "status" => "success",
            "message" => "Pendaftaran berhasil."
        ];
    } else {
        throw new Exception("Gagal mendaftar.");
    }

} catch (Exception $e) {
    $response = [
        "status" => "error",
        "message" => $e->getMessage()
    ];
}

// Output JSON
echo json_encode($response);
exit;
