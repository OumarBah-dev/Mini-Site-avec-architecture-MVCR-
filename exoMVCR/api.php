<?php
/*
 * Point d'entrée de l'API
*/
set_include_path("./src");

/* Inclusion des classes nécessaires */
require_once("RouterAPI.php");
require_once("view/ViewJSON.php");
require_once 'model/AnimalStorage.php';
require_once("model/AnimalStorageMySQL.php");
require_once("model/Animal.php");
require_once 'controller/Controller.php';
require_once("connexion.php");




if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code(204);
    exit;
}

// Connexion à la base de données
$pdo = connecter();

if ($pdo === null) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Connexion à la base de données impossible']);
    exit;
}

// Créer le storage
$storage = new AnimalStorageMySQL($pdo);

// Créer le routeur API et lancer l'application
$router = new RouterAPI();
$router->main($storage);