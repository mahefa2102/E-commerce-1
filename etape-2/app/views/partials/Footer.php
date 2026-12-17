<footer class="pied" id="contact">
    <div class="pied-grille">
        <div class="pied-colonne pied-adresse">
            <span class="pied-logo">Hexashop</span>
            <p>16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</p>
            <p>hexashop@company.com<br>010-020-0340</p>
        </div>

        <div class="pied-colonne">
            <b>Boutique</b>
            <?php foreach ($categories as $c): ?>
                <a href="/categorie/<?= $c['id'] ?>"><?= h($c['nom']) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="pied-colonne">
            <b>Liens utiles</b>
            <a href="/">Accueil</a>
            <a href="#contact">À propos</a>
            <a href="#contact">Aide</a>
            <a href="#contact">Contact</a>
        </div>

        <div class="pied-colonne">
            <b>Horaires</b>
            <span>Tous les jours<br>07:30 - 21:30</span>
            <span>North Miami Beach</span>
        </div>
    </div>
    <div class="pied-bas">Copyright © 2022 HexaShop Co., Ltd. Tous droits réservés. Design d'origine : TemplateMo.</div>
</footer>
