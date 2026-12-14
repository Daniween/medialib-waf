<?php
$db = new mysqli('db', 'web', 'Medialib-Web-2026', 'medialib');
$db->set_charset('utf8mb4');

$titre = $_GET['titre'] ?? '';

echo "<h1>Catalogue Médialib</h1>\n";
echo "<p>Résultats pour : $titre</p>\n";

$sql = "SELECT titre, auteur FROM livres WHERE titre LIKE '%$titre%'";
$res = $db->query($sql);

echo "<ul>\n";
while ($ligne = $res->fetch_row()) {
    echo "<li>$ligne[0] - $ligne[1]</li>\n";
}
echo "</ul>\n";
