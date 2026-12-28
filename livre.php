<?php
require_once __DIR__ . '/includes/db.php';
$st = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
$st->execute(array(isset($_GET['id']) ? (int) $_GET['id'] : 0));
$l = $st->fetch();
require __DIR__ . '/includes/header.php';
if (!$l) {
    echo '<p>Livre introuvable.</p>';
} else {
    $champs = array('auteur' => 'Auteur', 'editeur' => 'Éditeur', 'annee' => 'Année',
        'isbn' => 'ISBN', 'resume' => 'Résumé', 'nb_disponibles' => 'Exemplaires disponibles');
    echo '<div class="card p-4"><h1 class="h3">' . htmlspecialchars($l['titre']) . '</h1>';
    foreach ($champs as $cle => $nom) {
        echo '<p><strong>' . $nom . ' :</strong> ' . htmlspecialchars($l[$cle]) . '</p>';
    }
    echo '<a href="catalogue.php">Retour au catalogue</a></div>';
}
require __DIR__ . '/includes/footer.php';
