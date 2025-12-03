<?php
session_start();
header('Content-Type: application/json');

// Include database configuration
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    // Check if connection is successful
    if (!$db) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Koneksi database gagal'
        ]);
        exit;
    }

    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        // Hardcode untuk admin
        if ($username === 'admin' && $password === 'admin123') {
            $_SESSION['user_id'] = 0; // ID khusus admin
            $_SESSION['username'] = 'admin';
            $_SESSION['role'] = 'admin';
            $_SESSION['loggedin'] = true;
            
            echo json_encode([
                'status' => 'success',
                'role' => 'admin',
                'message' => 'Login admin berhasil'
            ]);
            exit;
        }

        // Cari user di database
        $query = "SELECT user_id, username, password, role FROM users WHERE username = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$username]);
        
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['loggedin'] = true;
                
                echo json_encode([
                    'status' => 'success',
                    'role' => $user['role'],
                    'message' => 'Login berhasil'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Password salah'
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Username tidak ditemukan'
            ]);
        }

    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
}
?>