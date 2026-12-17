<?php

class ProduitController
{
    public function liste()
    {
        $model = new ProduitModel(Flight::get('db'));

        page('Produits', [
            'titre' => 'Produits',
            'produits' => $model->tous(),
            'categorie' => null
        ]);
    }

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
}
