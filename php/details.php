<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'ID invalide']);
    exit;
}

$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM livres WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$livre = $result->fetch_assoc();

$stmt->close();
$conn->close();

if (!$livre) {
    http_response_code(404);
    echo json_encode(['error' => 'Livre non trouvé']);
    exit;
}

echo json_encode($livre, JSON_UNESCAPED_UNICODE);
