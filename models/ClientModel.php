<?php
class ClientModel extends Model
{
    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare('SELECT * FROM client WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
        // Cette méthode permet de rechercher un client dans la base de données en fonction de son adresse e-mail. Elle prend en paramètre une chaîne de caractères représentant l'adresse e-mail du client à rechercher. La méthode utilise une requête SQL préparée pour éviter les injections SQL et exécute cette requête avec l'adresse e-mail fournie. Si un client correspondant est trouvé, la méthode retourne un tableau associatif contenant les informations du client. Si aucun client n'est trouvé, elle retourne null.
        //on peut remplacer prepare par query mais c'est moins sécurisé car il y a un risque d'injection SQL si l'adresse e-mail n'est pas correctement échappée. L'utilisation de prepare et execute est donc recommandée pour les requêtes SQL avec des paramètres.
        //si on n'utilise (ni querry ni prepare ) le code devient 
    }

    public function findById(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM client WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
    //

    public function create(array $d): int
    {
        $st = $this->db->prepare(
            'INSERT INTO client (nom, prenom, email, password_hash, adresse, telephone)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $d['nom'], $d['prenom'], $d['email'],
            password_hash($d['password'], PASSWORD_DEFAULT),
            $d['adresse'], $d['telephone'],
        ]);
        return (int) $this->db->lastInsertId();
    }
}
