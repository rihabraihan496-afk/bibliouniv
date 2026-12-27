<?php
$pdo = new PDO("mysql:host=localhost;dbname=bibliouniv;charset=utf8mb4", "root", "");
$livres = $pdo->query("SELECT l.titre, l.auteur, l.couverture, l.nb_disponibles, c.nom AS categorie
    FROM livres l JOIN categories c ON l.categorie_id = c.id")->fetchAll();
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
<nav>
  <a href="index.php">Accueil</a>
  <a href="catalogue.php">Catalogue</a>
  <a href="contact.php">Contact</a>
  <a href="auth/login.php">Connexion</a>
</nav>
<h1>Catalogue</h1>
<div class="grille">
<?php foreach ($livres as $l) { ?>
  <div class="carte">
    <?php if ($l['couverture']) { ?>
      <img class="couv" src="assets/uploads/<?= htmlspecialchars($l['couverture']) ?>" alt="Couverture">
    <?php } else { ?>
      <div class="couv">Pas d'image</div>
    <?php } ?>
    <h3><?= htmlspecialchars($l['titre']) ?></h3>
    <p><?= htmlspecialchars($l['auteur']) ?></p>
    <p><?= htmlspecialchars($l['categorie']) ?></p>
    <?php if ($l['nb_disponibles'] > 0) { ?>
      <b class="dispo">Disponible</b>
    <?php } else { ?>
      <b class="indispo">Indisponible</b>
    <?php } ?>
  </div>
<?php } ?>
</div>