<?php
$fichier = $_GET['fichier'] ?? 'germinal.txt';

header('Content-Type: text/plain; charset=utf-8');
readfile(__DIR__ . '/couvertures/' . $fichier);
