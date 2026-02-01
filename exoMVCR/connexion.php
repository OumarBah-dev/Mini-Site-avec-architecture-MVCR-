<?php
function connecter(): ?PDO {
    require_once('../../../../private/mysql_config.php');

    // Options de connexion
    $options = [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ];

    // Connexion à la base de données
    try {
        $dsn = MYSQL_HOST . MYSQL_DB;
        $connection = new PDO($dsn, MYSQL_USER, MYSQL_PASSWORD, $options);
        return $connection;
    } catch (PDOException $e) {
        echo "Connexion à MySQL impossible : ", $e->getMessage();
        return null;
    }
}
