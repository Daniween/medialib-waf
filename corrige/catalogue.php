<?php
// catalogue.php - version corrigée (requête préparée + échappement des sorties)
$db = new mysqli('db', 'web', 'Medialib-Web-2026', 'medialib');
$db->set_charset('utf8mb4');

$titre = $_GET['titre'] ?? '';

echo "<h1>Catalogue Médialib</h1>\n";
echo "<p>Résultats pour : " . htmlspecialchars($titre) . "</p>\n";

$stmt = $db->prepare("SELECT titre, auteur FROM livres WHERE titre LIKE ?");
$motif = "%" . $titre . "%";
$stmt->bind_param("s", $motif);
$stmt->execute();
$res = $stmt->get_result();

echo "<ul>\n";
while ($ligne = $res->fetch_row()) {
    echo "<li>" . htmlspecialchars($ligne[0]) . " - " . htmlspecialchars($ligne[1]) . "</li>\n";
}
echo "</ul>\n";
