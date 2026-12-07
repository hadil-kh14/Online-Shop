<?php
class ClientModel extends Model
{
    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare('SELECT * FROM client WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM client WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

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
