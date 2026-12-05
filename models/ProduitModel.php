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



        // ================= FRONT OFFICE =================

    // Début de requête commun : produit + nom de sa catégorie
    private const SELECT_AVEC_CATEGORIE =
        'SELECT p.*, c.nom AS nom_categorie
         FROM produit p
         LEFT JOIN categorie c ON c.code = p.code_categorie';

    // Produits visibles par les clients, éventuellement filtrés par catégorie
    public function findDisponibles(?int $codeCategorie = null): array
    {
        $sql = self::SELECT_AVEC_CATEGORIE . ' WHERE p.disponible = 1';
        $params = [];

        if ($codeCategorie !== null) {
            $sql .= ' AND p.code_categorie = ?';     // .= ajoute du texte à la fin
            $params[] = $codeCategorie;
        }
        $sql .= ' ORDER BY p.reference DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Les produits en promo (pour l'accueil)
    public function findPromos(int $limite = 4): array
    {
        $stmt = $this->db->prepare(
            self::SELECT_AVEC_CATEGORIE . ' WHERE p.disponible = 1 AND p.en_promo = 1
             ORDER BY p.reference DESC LIMIT ?'
        );
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Les derniers produits ajoutés (pour l'accueil)
    public function findNouveautes(int $limite = 8): array
    {
        $stmt = $this->db->prepare(
            self::SELECT_AVEC_CATEGORIE . ' WHERE p.disponible = 1
             ORDER BY p.created_at DESC, p.reference DESC LIMIT ?'
        );
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Un produit avec le nom de sa catégorie (pour la page détail)
    public function findDetail(int $reference): ?array
    {
        $stmt = $this->db->prepare(self::SELECT_AVEC_CATEGORIE . ' WHERE p.reference = ?');
        $stmt->execute([$reference]);
        return $stmt->fetch() ?: null;
    }

    // Autres produits de la même catégorie, sauf le produit affiché
    public function findSimilaires(int $codeCategorie, int $saufReference, int $limite = 4): array
    {
        $stmt = $this->db->prepare(
            self::SELECT_AVEC_CATEGORIE . ' WHERE p.disponible = 1
             AND p.code_categorie = ? AND p.reference <> ?
             ORDER BY RAND() LIMIT ?'
        );
        $stmt->bindValue(1, $codeCategorie, PDO::PARAM_INT);
        $stmt->bindValue(2, $saufReference, PDO::PARAM_INT);
        $stmt->bindValue(3, $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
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