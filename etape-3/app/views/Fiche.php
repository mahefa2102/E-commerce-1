<section class="fiche-page">
    <div class="fil-ariane">
        <a href="/">Accueil</a> &nbsp;/&nbsp;
        <a href="/produits">Produits</a> &nbsp;/&nbsp;
        <span class="courant"><?= h($produit['nom']) ?></span>
    </div>

    <div class="fiche">
        <div class="fiche-photo">
            <img src="/<?= h($produit['photo']) ?>" alt="<?= h($produit['nom']) ?>">
        </div>

        <div class="fiche-infos">
            <a href="/categorie/<?= $produit['categorie_id'] ?>" class="surtitre"><?= h($produit['categorie_nom']) ?></a>
            <h1 class="titre-fiche"><?= h($produit['nom']) ?></h1>
            <span class="prix-fiche"><?= prix($produit['prix']) ?></span>
            <p class="description"><?= h($produit['description']) ?></p>

            <div class="achat">
                <div class="quantite">
                    <span>Quantité</span>
                    <div class="compteur">
                        <button type="button" id="dec" aria-label="Diminuer la quantité">−</button>
                        <span id="qty">1</span>
                        <button type="button" id="inc" aria-label="Augmenter la quantité">+</button>
                    </div>
                </div>
                <div class="total"><span>Total</span><b id="total"><?= prix($produit['prix']) ?></b></div>
                <button type="button" class="bouton-achat">Ajouter au panier</button>
            </div>
        </div>
    </div>
</section>

<section class="similaires">
    <div class="similaires-tete">
        <h2 class="titre-similaire">Vous aimerez <em>aussi.</em></h2>
        <a href="/produits" class="lien-souligne petit">Tous les produits</a>
    </div>
    <div class="grille-similaires">
        <?php foreach ($autres as $p): ?>
            <?php Flight::render('partials/Carte', ['p' => $p, 'classe' => 'carte-moyenne']); ?>
        <?php endforeach; ?>
    </div>
</section>

<script>
(function () {
    var q = 1, price = <?= (float) $produit['prix'] ?>;
    var qty = document.getElementById('qty'), total = document.getElementById('total');
    function maj() { qty.textContent = q; total.textContent = '$' + (price * q).toFixed(2); }
    document.getElementById('dec').addEventListener('click', function () { q = Math.max(1, q - 1); maj(); });
    document.getElementById('inc').addEventListener('click', function () { q = Math.min(99, q + 1); maj(); });
})();
</script>
