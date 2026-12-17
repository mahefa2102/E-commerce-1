<?php

$db = new PDO('sqlite:' . __DIR__ . '/shop.db');

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Si la base est vide, on crée les tables et les données de test
$existe = $db->query("SELECT name FROM sqlite_master WHERE name = 'produit'")->fetch();

if (!$existe) {
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
}

return $db;
