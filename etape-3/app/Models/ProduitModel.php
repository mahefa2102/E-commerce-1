<?php

class ProduitModel
{
    public $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function tous()
    {
        return $this->db->query('SELECT * FROM produit ORDER BY id')->fetchAll();
    }

    public function parCategorie($idCategorie)
    {
        $stmt = $this->db->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
        $stmt->execute([$idCategorie]);

        return $stmt->fetchAll();
    }

    public function derniers($idCategorie, $limite)
    {
        $stmt = $this->db->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
        $stmt->execute([$idCategorie, $limite]);

        return $stmt->fetchAll();
    }

    public function fiche($id)
    {
        $stmt = $this->db->prepare('
            SELECT produit.*, categorie.nom AS categorie_nom
            FROM produit
            JOIN categorie ON categorie.id = produit.categorie_id
            WHERE produit.id = ?
        ');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Même catégorie d'abord, puis les plus récents
    public function similaires($id, $categorieId, $limite)
    {
        $stmt = $this->db->prepare('
            SELECT * FROM produit
            WHERE id != ?
            ORDER BY (categorie_id = ?) DESC, id DESC
            LIMIT ?
        ');
        $stmt->execute([$id, $categorieId, $limite]);

        return $stmt->fetchAll();
    }
}
