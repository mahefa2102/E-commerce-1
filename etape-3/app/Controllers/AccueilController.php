<?php

class AccueilController
{
    // Accueil : un bloc de nouveautés par catégorie
    public function index()
    {
        $categorieModel = new CategorieModel(Flight::get('db'));
        $produitModel = new ProduitModel(Flight::get('db'));

        $nouveautes = [];
        foreach ($categorieModel->liste() as $categorie) {
            $nouveautes[] = [
                'categorie' => $categorie,
                'produits' => $produitModel->derniers($categorie['id'], 3)
            ];
        }

        page('Home', ['titre' => 'Accueil', 'nouveautes' => $nouveautes]);
    }
}
