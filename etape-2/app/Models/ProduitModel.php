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
}
