<?php
try{
    // Connexion à la bdd
    $db = new PDO('mysql:host=localhost;dbname=gestionproduit', 'root','');
    $db->exec('SET NAMES "UTF8"');
    echo 'Connexion établie';
} catch (PDOException $e){
    echo 'Erreur : '. $e->getMessage();
    die();
}