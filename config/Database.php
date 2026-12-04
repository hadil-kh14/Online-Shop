<?php
class Database
{
    // "static" = une seule connexion partagée par toute l'application
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        // On ne se connecte qu'une seule fois (au premier appel)
        if (self::$pdo === null) {
            $c = require __DIR__ . '/config.php';
            $dsn = "mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4";

            self::$pdo = new PDO($dsn, $c['db_user'], $c['db_pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // affiche les erreurs SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // résultats en tableaux ['nom' => ...]
            ]);
        }
        return self::$pdo;
    }
}