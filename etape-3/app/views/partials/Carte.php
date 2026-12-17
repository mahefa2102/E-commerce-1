<a href="/produit/<?= $p['id'] ?>" class="carte <?= $classe ?? '' ?>">
    <img src="/<?= h($p['photo']) ?>" alt="<?= h($p['nom']) ?>">
    <span class="carte-info">
        <span class="carte-nom"><?= h($p['nom']) ?></span>
        <span class="carte-prix"><?= prix($p['prix']) ?></span>
    </span>
</a>
