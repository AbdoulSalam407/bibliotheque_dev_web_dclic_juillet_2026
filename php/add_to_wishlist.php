<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
$id_livre = isset($data['id_livre']) ? (int)$data['id_livre'] : 0;
$id_lecteur = DEFAULT_LECTEUR_ID;
$date_emprunt = date('Y-m-d');
$date_retour = date('Y-m-d', strtotime('+30 days'));

if ($id_livre <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'ID livre invalide']);
    exit;
}

$conn = getConnection();

// Vérifier si déjà dans la liste
$check = $conn->prepare("SELECT id_livre FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
$check->bind_param('ii', $id_livre, $id_lecteur);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();
    $conn->close();
    echo json_encode(['message' => 'Déjà dans votre liste de lecture']);
    exit;
}
$check->close();

$stmt = $conn->prepare(
    "INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param('iiss', $id_livre, $id_lecteur, $date_emprunt, $date_retour);

if ($stmt->execute()) {
    echo json_encode(['message' => 'Livre ajouté à votre liste de lecture']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de l\'ajout']);
}

$stmt->close();
$conn->close();
