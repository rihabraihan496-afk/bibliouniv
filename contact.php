<?php
require_once __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/header.php';
?>
<form class="card p-4 mx-auto formulaire" id="contact">
    <h1 class="h4">Contact</h1>
    <input name="nom" class="form-control mb-2" placeholder="Nom" required>
    <input name="email" type="email" class="form-control mb-2" placeholder="E-mail" required>
    <input name="sujet" class="form-control mb-2" placeholder="Sujet" required>
    <textarea name="message" class="form-control mb-2" rows="5" placeholder="Message" required></textarea>
    <button class="btn btn-primary">Envoyer</button>
    <div id="retour" class="mt-2"></div>
</form>
<script>
document.getElementById('contact').addEventListener('submit', function (e) {
    e.preventDefault();
    var f = this;
    fetch('ajax/contact.php', { method: 'POST', body: new FormData(f) })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            document.getElementById('retour').textContent = d.message;
            if (d.success) f.reset();
        });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
