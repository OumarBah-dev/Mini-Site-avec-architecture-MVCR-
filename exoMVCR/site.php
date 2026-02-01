<?php
/*
 * On indique que les chemins des fichiers qu'on inclut
 * seront relatifs au répertoire src.
*/
set_include_path("./src");

/* Inclusion des classes utilisées dans ce fichier */
require_once("PathInfoRouter.php");
require_once("Router.php");
require_once("view/View.php");
require_once("model/AnimalStorage.php");
require_once("model/AnimalStorageStub.php");
require_once("model/AnimalStorageMySQL.php");
require_once("model/AnimalStorageSession.php");
require_once("model/AnimalBuilder.php");
require_once("controller/Controller.php");
require_once("connexion.php");

session_name("DM");
session_start();
$pdo = connecter();

$router = new Router();

// $storage = new AnimalStorageStub();
$storage = new AnimalStorageMySQL($pdo);

/*
 * Cette page est simplement le point d'arrivée de l'internaute
 * sur notre site. On se contente de créer un routeur
 * et de lancer son main.
*/
$router->main($storage);
?>