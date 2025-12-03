<?php
header('Content-Type: application/json');
include '../config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    try {
        $query = "UPDATE orders SET payment_status = ? WHERE order_id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$status, $order_id]);
        
        echo json_encode([
            'status' => 'success', 
            'message' => 'Status pembayaran berhasil diupdate'
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Gagal update status: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Invalid request method'
    ]);
}
?>