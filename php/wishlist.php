<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

$id_lecteur = DEFAULT_LECTEUR_ID;

$conn = getConnection();
$stmt = $conn->prepare(
    "SELECT l.id, l.titre, l.auteur, l.maison_edition, ll.date_emprunt, ll.date_retour
     FROM liste_lecture ll
     JOIN livres l ON ll.id_livre = l.id
     WHERE ll.id_lecteur = ?
     ORDER BY ll.date_emprunt DESC"
);
$stmt->bind_param('i', $id_lecteur);
$stmt->execute();
$result = $stmt->get_result();

$liste = [];
while ($row = $result->fetch_assoc()) {
    $liste[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($liste, JSON_UNESCAPED_UNICODE);
