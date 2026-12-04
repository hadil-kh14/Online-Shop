<?php
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        // Chaque Model reçoit automatiquement la connexion à la base
        $this->db = Database::getConnection();
    }
}