<?php
class ProduitModel extends Model
{
    // Tous les produits + le NOM de leur catégorie (grâce à la jointure)
    public function findAll(): array
    {
        $sql = 'SELECT p.*, c.nom AS nom_categorie
                FROM produit p
                LEFT JOIN categorie c ON c.code = p.code_categorie
                ORDER BY p.reference DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $reference): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM produit WHERE reference = ?');
        $stmt->execute([$reference]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $p): void
    {
        $sql = 'INSERT INTO produit
                    (designation, quantite_stock, prix, photo, disponible, en_promo, prix_promo, code_categorie)
                VALUES
                    (:designation, :quantite_stock, :prix, :photo, :disponible, :en_promo, :prix_promo, :code_categorie)';
        $this->db->prepare($sql)->execute($this->parametres($p));
    }

    public function update(int $reference, array $p): void
    {
        $sql = 'UPDATE produit SET
                    designation = :designation, quantite_stock = :quantite_stock, prix = :prix,
                    photo = :photo, disponible = :disponible, en_promo = :en_promo,
                    prix_promo = :prix_promo, code_categorie = :code_categorie
                WHERE reference = :reference';
        $params = $this->parametres($p);
        $params['reference'] = $reference;
        $this->db->prepare($sql)->execute($params);
    }

    public function delete(int $reference): void
    {
        $stmt = $this->db->prepare('DELETE FROM produit WHERE reference = ?');
        $stmt->execute([$reference]);
    }

    // Prépare les valeurs dans le format attendu par la base
    private function parametres(array $p): array
    {
        return [
            'designation'    => $p['designation'],
            'quantite_stock' => (int) $p['quantite_stock'],
            'prix'           => $p['prix'],
            'photo'          => $p['photo'],                  // nom du fichier ou null
            'disponible'     => $p['disponible'] ? 1 : 0,     // BOOLEAN en MySQL = 0 ou 1
            'en_promo'       => $p['en_promo'] ? 1 : 0,
            'prix_promo'     => $p['en_promo'] ? $p['prix_promo'] : null,
            'code_categorie' => (int) $p['code_categorie'],
        ];
    }
}