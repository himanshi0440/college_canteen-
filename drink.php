<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['cusid'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$cusid = $_SESSION['cusid'];
$mysqli = new mysqli("localhost", "root", "", "customer");

if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => "Connection failed: " . $mysqli->connect_error]);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);
if (!$data || !isset($data['name']) || !isset($data['price']) || !isset($data['qty'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$name = $data['name'];
$price = (float)$data['price'];
$qty = (int)$data['qty'];

$stmt = $mysqli->prepare("INSERT INTO drinks (cusid, name, price, qty) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isdi", $cusid, $name, $price, $qty);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'New record inserted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>
