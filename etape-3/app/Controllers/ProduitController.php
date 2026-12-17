<?php

class ProduitController
{
    // Tous les produits
    public function liste()
    {
        $model = new ProduitModel(Flight::get('db'));

        page('Produits', [
            'titre' => 'Produits',
            'produits' => $model->tous(),
            'categorie' => null
        ]);
    }

    // Produits d'une catégorie
    public function parCategorie($id)
    {
        $categorie = (new CategorieModel(Flight::get('db')))->trouver($id);

        if (!$categorie) {
            Flight::notFound();
            return;
        }

        $model = new ProduitModel(Flight::get('db'));

        page('Produits', [
            'titre' => $categorie['nom'],
            'produits' => $model->parCategorie($id),
            'categorie' => $categorie
        ]);
    }

    // Fiche d'un produit
    public function fiche($id)
    {
        $model = new ProduitModel(Flight::get('db'));
        $produit = $model->fiche($id);

        if (!$produit) {
            Flight::notFound();
            return;
        }

        page('Fiche', [
            'titre' => $produit['nom'],
            'produit' => $produit,
            'autres' => $model->similaires($id, $produit['categorie_id'], 3)
        ]);
    }
}
