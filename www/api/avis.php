<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erreur' => 'méthode POST attendue']);
    exit;
}

$donnees = json_decode(file_get_contents('php://input'), true);
if (!is_array($donnees) || !isset($donnees['livre'], $donnees['texte'])) {
    http_response_code(400);
    echo json_encode(['erreur' => 'champs livre et texte attendus']);
    exit;
}

$livre = (int) $donnees['livre'];
$texte = (string) $donnees['texte'];

$db = new mysqli('db', 'web', 'Medialib-Web-2026', 'medialib');
$db->set_charset('utf8mb4');
$stmt = $db->prepare('INSERT INTO avis (livre_id, texte) VALUES (?, ?)');
$stmt->bind_param('is', $livre, $texte);
$stmt->execute();

http_response_code(201);
echo json_encode(['id' => $stmt->insert_id, 'livre' => $livre, 'texte' => $texte]);
