<section class="hero">
    <div class="hero-texte">
        <span class="surtitre">Boutique en ligne · Mode femme, homme, enfant</span>
        <h1>Les détails font <em>toute la différence.</em></h1>
        <p class="intro">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
        <div class="hero-actions">
            <a href="/produits" class="bouton-plein">Découvrir la collection</a>
            <a href="#nouveautes" class="lien-souligne">Voir les nouveautés</a>
        </div>
    </div>
    <div class="hero-visuel">
        <img class="hv-grande" src="/assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs de shopping">
        <img class="hv-ronde" src="/assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac">
        <img class="hv-sac" src="/assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires">
        <div class="hv-badge">Nouvelle collection</div>
    </div>
</section>

<div class="bande">
    <div>
        <?php foreach ($categories as $c): ?>
            <span><?= h($c['nom']) ?></span>
        <?php endforeach; ?>
    </div>
</div>

<section class="univers">
    <div class="titre-ligne">
        <h2 class="titre-section">Quatre façons<br>de s'habiller.</h2>
        <p class="sous-titre">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
    </div>
    <div class="vignettes">
        <?php foreach ($categories as $i => $c): ?>
            <a href="/categorie/<?= $c['id'] ?>" class="vignette">
                <img src="/assets/images/<?= h($c['image']) ?>" alt="<?= h($c['nom']) ?>">
                <span class="vignette-nom">
                    <?= h($c['nom']) ?>
                    <span class="vignette-num"><?= sprintf('%02d', $i + 1) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="nouveautes" id="nouveautes">
    <h2 class="titre-section">Les nouveautés</h2>

    <?php foreach ($nouveautes as $n): ?>
        <div class="rayon">
            <div class="rayon-intro">
                <h3><?= h($n['categorie']['nom']) ?></h3>
                <p><?= h($n['categorie']['description']) ?></p>
                <a href="/categorie/<?= $n['categorie']['id'] ?>" class="lien-souligne petit">Tout voir</a>
            </div>

            <?php foreach ($n['produits'] as $p): ?>
                <?php Flight::render('partials/Carte', ['p' => $p, 'classe' => 'carte-petite']); ?>
            <?php endforeach; ?>

            <?php if (!$n['produits']): ?>
                <p class="vide">Aucun produit pour le moment.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>

<section class="bloc">
    <div class="bloc-vert">
        <div class="bloc-texte">
            <span class="surtitre">Maroquinerie</span>
            <h2 class="titre-section">Sacs en cuir, <em>nouvelle collection.</em></h2>
            <p>Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
            <a href="/produits" class="bouton-clair">Découvrir</a>
        </div>
        <div class="bloc-images">
            <img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires">
            <img src="/assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac">
        </div>
    </div>
</section>

<section class="newsletter">
    <h2 class="titre-news">Abonnez-vous et recevez <em>30 % de réduction.</em></h2>
    <p>Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
    <form>
        <label for="mail" class="cache">Adresse e-mail</label>
        <input id="mail" type="email" placeholder="votre@email.com">
        <button type="button">Je m'abonne</button>
    </form>
</section>
