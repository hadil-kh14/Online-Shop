<?php
class CategorieModel extends Model
{
    // READ : toutes les catégories, triées par nom
    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM categorie ORDER BY nom')->fetchAll();
    }

    // READ : une seule catégorie (ou null si elle n'existe pas)
    public function find(string $code): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categorie WHERE code = ?');
        $stmt->execute([$code]);
        return $stmt->fetch() ?: null;
    }

    // CREATE
    public function create(string $code, string $nom, string $description): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO categorie (code, nom, description) VALUES (?, ?, ?)'
        );
        $stmt->execute([$code, $nom, $description]);
    }

    // UPDATE (le code ne change pas : c'est l'identifiant)
    public function update(string $code, string $nom, string $description): void
    {
        $stmt = $this->db->prepare(
            'UPDATE categorie SET nom = ?, description = ? WHERE code = ?'
        );
        $stmt->execute([$nom, $description, $code]);
    }

    // DELETE
    public function delete(string $code): void
    {
        $stmt = $this->db->prepare('DELETE FROM categorie WHERE code = ?');
        $stmt->execute([$code]);
    }
}