<?php
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $nama_pengirim = $_POST['name'];
    $pesan = $_POST['message'];

    $sql = "INSERT INTO ucapan (order_id, nama_pengirim, pesan, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $order_id, $nama_pengirim, $pesan);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Ucapan berhasil dikirim!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengirim ucapan.']);
    }

    $stmt->close();
    $conn->close();
} else if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Untuk mengambil daftar ucapan berdasarkan order_id
    $order_id = $_GET['order_id'];

    $sql = "SELECT nama_pengirim, pesan, created_at FROM ucapan WHERE order_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $wishes = [];
    while ($row = $result->fetch_assoc()) {
        $wishes[] = $row;
    }

    echo json_encode($wishes);

    $stmt->close();
    $conn->close();
}
?>