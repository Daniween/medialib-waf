<?php
// couverture.php - version corrigée (impossible de sortir du dossier couvertures)
$fichier = basename($_GET['fichier'] ?? 'germinal.txt');
$chemin = __DIR__ . '/couvertures/' . $fichier;

header('Content-Type: text/plain; charset=utf-8');
if (!is_file($chemin)) {
    http_response_code(404);
    exit("Couverture introuvable\n");
}
readfile($chemin);
