<?php

require_once __DIR__ . '/../Models/CategorieModel.php';
require_once __DIR__ . '/../Models/ProduitModel.php';
require_once __DIR__ . '/../Controllers/AccueilController.php';
require_once __DIR__ . '/../Controllers/ProduitController.php';

$accueil = new AccueilController();
$produit = new ProduitController();

Flight::route('GET /', [$accueil, 'index']);

Flight::route('GET /produits', [$produit, 'liste']);
Flight::route('GET /categorie/@id:[0-9]+', [$produit, 'parCategorie']);
Flight::route('GET /produit/@id:[0-9]+', [$produit, 'fiche']);
