<?php

// Échappe un texte avant de l'afficher
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Ajoute class="actif" si le lien est la page courante
function lien_actif($lien)
{
    return Flight::request()->url === $lien ? ' class="actif"' : '';
}

// Affiche un prix : 90 devient $90.00
function prix($montant)
{
    return '$' . number_format($montant, 2, '.', '');
}

// Assemble header + vue + footer dans le layout
function page($vue, $donnees = [])
{
    $categories = (new CategorieModel(Flight::get('db')))->liste();

    Flight::render('partials/Header', ['categories' => $categories], 'header');
    Flight::render('partials/Footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $donnees + ['categories' => $categories], 'contenu');
    Flight::render('Layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);
}
