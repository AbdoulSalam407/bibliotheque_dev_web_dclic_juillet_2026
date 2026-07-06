<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($query === '') {
    echo json_encode([]);
    exit;
}

$conn = getConnection();
$stmt = $conn->prepare(
    "SELECT id, titre, auteur, maison_edition, nombre_exemplaire
     FROM livres
     WHERE titre LIKE ? OR auteur LIKE ?
     ORDER BY titre ASC"
);

$like = '%' . $query . '%';
$stmt->bind_param('ss', $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$livres = [];
while ($row = $result->fetch_assoc()) {
    $livres[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($livres, JSON_UNESCAPED_UNICODE);
