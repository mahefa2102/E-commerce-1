<div class="annonce">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>

<header class="entete">
    <a href="/" class="logo">Hexashop</a>

    <nav class="menu">
        <a href="/">Accueil</a>
        <?php foreach ($categories as $c): ?>
            <a href="/categorie/<?= $c['id'] ?>"<?= lien_actif('/categorie/' . $c['id']) ?>><?= h($c['nom']) ?></a>
        <?php endforeach; ?>
        <a href="/produits"<?= lien_actif('/produits') ?>>Produits</a>
        <a href="#contact">À propos</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="#" class="panier">Panier (0)</a>
</header>
