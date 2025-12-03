<?php
header('Content-Type: application/json');
include '../config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode([]);
    exit;
}

try {
    $query = "SELECT o.order_id, u.username, o.payment_status, o.domain_link, o.created_at 
              FROM orders o 
              JOIN users u ON o.user_id = u.user_id 
              ORDER BY o.created_at DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($orders);
    
} catch (Exception $e) {
    echo json_encode([]);
}
?>