<?php
require_once __DIR__ . '/includes/db.php';
$cats = $pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 mb-3">Catalogue des livres</h1>
<div class="row g-2 mb-3">
    <div class="col-md-6"><input id="q" class="form-control" placeholder="Titre, auteur ou ISBN"></div>
    <div class="col-md-3"><select id="cat" class="form-select"><option value="0">Toutes les catégories</option>
    <?php foreach ($cats as $c): ?><option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nom']); ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-md-3 form-check pt-2"><input type="checkbox" id="dispo" class="form-check-input"> <label for="dispo">Disponibles seulement</label></div>
</div>
<div id="liste" class="row g-3"></div>
<div id="pages" class="mt-3 d-flex gap-2 flex-wrap"></div>
<script>
function el(tag, classe, texte) {
    var e = document.createElement(tag);
    e.className = classe;
    if (texte) e.textContent = texte; // textContent protège contre XSS
    return e;
}
var dernier = 0;
function charger(page) {
    var numero = ++dernier;
    var url = 'ajax/livres.php?page=' + page
        + '&q=' + encodeURIComponent(document.getElementById('q').value)
        + '&cat=' + document.getElementById('cat').value
        + '&dispo=' + (document.getElementById('dispo').checked ? 1 : 0);
    fetch(url).then(function (r) { return r.json(); }).then(function (data) {
        if (numero !== dernier) return; // ignorer une ancienne réponse
        var liste = document.getElementById('liste');
        liste.innerHTML = '';
        data.livres.forEach(function (l) {
            var col = el('div', 'col-12 col-sm-6 col-lg-4');
            var carte = el('div', 'card h-100');
            var corps = el('div', 'card-body');
            var lien = el('a', 'h5 d-block', l.titre);
            lien.href = 'livre.php?id=' + l.id;
            var ok = l.nb_disponibles > 0;
            corps.appendChild(lien);
            corps.appendChild(el('p', 'mb-2', l.auteur + ' — ' + l.categorie));
            corps.appendChild(el('span', 'badge ' + (ok ? 'bg-success' : 'bg-danger'), ok ? 'Disponible' : 'Indisponible'));
            carte.appendChild(el('div', 'couverture', '📘'));
            carte.appendChild(corps);
            col.appendChild(carte);
            liste.appendChild(col);
        });
        if (!data.livres.length) liste.textContent = 'Aucun livre trouvé.';
        var pages = document.getElementById('pages');
        pages.innerHTML = '';
        for (let i = 1; i <= data.pages; i++) {
            var b = el('button', 'btn btn-sm ' + (i === page ? 'btn-primary' : 'btn-outline-primary'), String(i));
            b.onclick = function () { charger(i); };
            pages.appendChild(b);
        }
    });
}
['q', 'cat', 'dispo'].forEach(function (id) {
    document.getElementById(id).addEventListener('input', function () { charger(1); });
});
charger(1);
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
