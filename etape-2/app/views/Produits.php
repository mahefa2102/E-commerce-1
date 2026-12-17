<section class="liste-tete">
    <div class="fil-ariane">
        <a href="/">Accueil</a> &nbsp;/&nbsp;
        <?php if ($categorie): ?>
            <a href="/produits">Produits</a> &nbsp;/&nbsp;
            <span class="courant"><?= h($categorie['nom']) ?></span>
        <?php else: ?>
            <span class="courant">Produits</span>
        <?php endif; ?>
    </div>

    <div class="liste-titre">
        <?php if ($categorie): ?>
            <h1 class="titre-page"><em><?= h($categorie['nom']) ?>.</em></h1>
            <p class="intro-liste"><?= h($categorie['description']) ?></p>
        <?php else: ?>
            <h1 class="titre-page">Tous nos <em>produits.</em></h1>
            <p class="intro-liste">Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
        <?php endif; ?>
    </div>

    <div class="onglets">
        <a href="/produits"<?= lien_actif('/produits') ?>>Tout</a>
        <?php foreach ($categories as $c): ?>
            <a href="/categorie/<?= $c['id'] ?>"<?= lien_actif('/categorie/' . $c['id']) ?>><?= h($c['nom']) ?></a>
        <?php endforeach; ?>
    </div>
</section>

<section class="liste">
    <div class="grille-produits">
        <?php foreach ($produits as $p): ?>
            <?php Flight::render('partials/Carte', ['p' => $p]); ?>
        <?php endforeach; ?>
    </div>

    <?php if (!$produits): ?>
        <p class="vide">Aucun produit pour le moment.</p>
    <?php endif; ?>
</section>
