<?php

class CategorieModel
{
    public $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function liste()
    {
        return $this->db->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
    }

    public function trouver($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM categorie WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }
}
