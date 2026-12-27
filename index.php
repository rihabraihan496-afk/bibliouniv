<?php
$pdo = new PDO("mysql:host=localhost;dbname=bibliouniv;charset=utf8mb4", "root", "");
$livres = $pdo->query("SELECT titre, auteur FROM livres ORDER BY date_ajout DESC, id DESC LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
<header>
  <nav>
    <a href="index.php">Accueil</a>
    <a href="catalogue.php">Catalogue</a>
    <a href="contact.php">Contact</a>
    <a href="auth/login.php">Connexion</a>
  </nav>
</header>
<main>
  <h1>BiblioUniv</h1>
  <section>
    <p>Bienvenue à la bibliothèque universitaire : consultez le catalogue et réservez vos livres en ligne.</p>
    <p><b>Horaires :</b> Dimanche - Jeudi, 08h00 - 16h00</p>
  </section>
  <h2>Derniers livres ajoutés</h2>
  <div class="grille">
  <?php foreach ($livres as $l) { ?>
    <div class="carte">
      <h3><?= htmlspecialchars($l['titre']) ?></h3>
      <p><?= htmlspecialchars($l['auteur']) ?></p>
    </div>
  <?php } ?>
  </div>
</main>
<footer>BiblioUniv 2026/2027</footer>