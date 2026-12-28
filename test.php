<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=bibliouniv", "root", "");
$nombre = $pdo->query("SELECT COUNT(*) FROM livres")->fetchColumn();
echo "Nombre de livres : " . $nombre;