<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
$id_livre = isset($data['id_livre']) ? (int)$data['id_livre'] : 0;
$id_lecteur = DEFAULT_LECTEUR_ID;

if ($id_livre <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'ID livre invalide']);
    exit;
}

$conn = getConnection();
$stmt = $conn->prepare("DELETE FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
$stmt->bind_param('ii', $id_livre, $id_lecteur);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['message' => 'Livre retiré de votre liste de lecture']);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Livre non trouvé dans la liste']);
}

$stmt->close();
$conn->close();
