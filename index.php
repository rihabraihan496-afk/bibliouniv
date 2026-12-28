<?php
require_once __DIR__ . '/includes/db.php';

// Les 6 derniers livres ajoutés
$sql = 'SELECT l.titre, l.auteur, l.nb_disponibles, c.nom AS categorie
        FROM livres l
        JOIN categories c ON c.id = l.categorie_id
        ORDER BY l.date_ajout DESC, l.id DESC
        LIMIT 6';
$livres = $pdo->query($sql)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="accueil p-4 mb-4">
    <h1>Bienvenue à la bibliothèque universitaire</h1>
    <p>Recherchez, réservez et suivez vos emprunts en ligne.</p>
    <p class="mb-0"><strong>Horaires :</strong> du dimanche au jeudi, de 08h00 à 16h30.</p>
</section>

<h2 class="h4 mb-3">Derniers livres ajoutés</h2>
<div class="row g-3">
<?php foreach ($livres as $livre): ?>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100">
            <div class="couverture">📘</div>
            <div class="card-body">
                <h3 class="h5"><?php echo htmlspecialchars($livre['titre']); ?></h3>
                <p class="mb-2"><?php echo htmlspecialchars($livre['auteur']); ?><br>
                <small class="text-muted"><?php echo htmlspecialchars($livre['categorie']); ?></small></p>
                <?php if ($livre['nb_disponibles'] > 0): ?>
                    <span class="badge bg-success">Disponible</span>
                <?php else: ?>
                    <span class="badge bg-danger">Indisponible</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
