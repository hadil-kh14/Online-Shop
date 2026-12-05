<?php
class CategorieModel extends Model
{
    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM categorie ORDER BY nom')->fetchAll();
    }

    public function find(int $code): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categorie WHERE code = ?');
        $stmt->execute([$code]);
        return $stmt->fetch() ?: null;
    }

    // Sert à vérifier qu'un nom n'est pas déjà pris (le nom est UNIQUE)
    public function findByNom(string $nom): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categorie WHERE nom = ?');
        $stmt->execute([$nom]);
        return $stmt->fetch() ?: null;
    }

    // Plus de code en paramètre : MySQL le génère (AUTO_INCREMENT)
    public function create(string $nom, string $description): void
    {
        $stmt = $this->db->prepare('INSERT INTO categorie (nom, description) VALUES (?, ?)');
        $stmt->execute([$nom, $description]);
    }

    public function update(int $code, string $nom, string $description): void
    {
        $stmt = $this->db->prepare('UPDATE categorie SET nom = ?, description = ? WHERE code = ?');
        $stmt->execute([$nom, $description, $code]);
    }

    public function delete(int $code): void
    {
        $stmt = $this->db->prepare('DELETE FROM categorie WHERE code = ?');
        $stmt->execute([$code]);
    }

    // Combien de produits appartiennent à cette catégorie ?
    public function countProduits(int $code): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM produit WHERE code_categorie = ?');
        $stmt->execute([$code]);
        return (int) $stmt->fetchColumn();   // fetchColumn = une seule valeur
    }
}