<?php
class CommandeModel extends Model
{
    const EN_ATTENTE = 'en attente';
    const VALIDEE    = 'validée';
    const LIVREE     = 'livrée';

    /**
     * Crée la commande dans une transaction (cf. diagramme de séquence) :
     * vérifier stock -> créer commande -> lignes -> décrémenter stock -> COMMIT.
     * Lance une RuntimeException (message affichable) si le stock est insuffisant.
     */
    public function creer(int $idClient, array $panier): int
    {
        if (!$panier) {
            throw new RuntimeException('Votre panier est vide.');
        }

        $this->db->beginTransaction();
        try {
            // FOR UPDATE : verrouille les lignes produit pendant la transaction
            $sel = $this->db->prepare(
                'SELECT reference, designation, quantite_stock, disponible,
                        IF(en_promo = 1, prix_promo, prix) AS prix_final
                 FROM produit WHERE reference = ? FOR UPDATE' // on verrouille les lignes produit pour éviter les conflits de stock
            );

            $lignes = [];
            $total  = 0.0;
            foreach ($panier as $ref => $qte) {
                $sel->execute([(int) $ref]); // on récupère les informations du produit avec la référence donnée
                $p = $sel->fetch(); // on récupère les informations du produit sous forme de tableau associatif 
                if (!$p || !$p['disponible']) {
                    throw new RuntimeException("Un produit de votre panier n'est plus disponible.");
                }
                if ($p['quantite_stock'] < $qte) {
                    throw new RuntimeException(
                        "Stock insuffisant pour « {$p['designation']} » (reste {$p['quantite_stock']})."
                    );
                }
                $lignes[] = [(int) $ref, (int) $qte, (float) $p['prix_final']];
                $total   += $p['prix_final'] * $qte;
            }

            $this->db->prepare(
                'INSERT INTO commande (id_client, date_commande, statut, total) VALUES (?, NOW(), ?, ?)'
            )->execute([$idClient, self::EN_ATTENTE, round($total, 2)]);
            $idCommande = (int) $this->db->lastInsertId();

            $insLigne = $this->db->prepare(
                'INSERT INTO ligne_commande (id_commande, ref_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)'
            );
            $majStock = $this->db->prepare(
                'UPDATE produit SET quantite_stock = quantite_stock - ? WHERE reference = ?'
            );
            foreach ($lignes as [$ref, $qte, $prix]) {
                $insLigne->execute([$idCommande, $ref, $qte, $prix]);
                $majStock->execute([$qte, $ref]);
            }

            $this->db->commit();
            return $idCommande; //on la retourne dans le controller pour l'afficher dans le message flash
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    //cette methode a pour but de créer une commande dans la base de données en utilisant une transaction. Elle prend en paramètre l'identifiant du client et un tableau associatif représentant le panier. La méthode vérifie d'abord si le panier est vide et lance une exception si c'est le cas. Ensuite, elle commence une transaction et prépare une requête pour récupérer les informations des produits dans le panier avec un verrouillage des lignes pour éviter les conflits de stock. Elle vérifie ensuite la disponibilité et la quantité en stock de chaque produit, calcule le total de la commande, insère la commande dans la table "commande", puis insère les lignes de commande dans la table "ligne_commande" et met à jour les quantités en stock des produits. Enfin, elle valide la transaction et retourne l'identifiant de la commande créée. Si une erreur se produit à n'importe quelle étape, elle annule la transaction et relance l'exception.
    // le verouillage des lignes produit avec "FOR UPDATE" est important pour éviter que deux commandes ne modifient le stock en même temps et provoquent des incohérences.

    // ---------- Côté client ----------
    public function parClient(int $idClient): array
    {
        $st = $this->db->prepare('SELECT * FROM commande WHERE id_client = ? ORDER BY date_commande DESC, id DESC');
        $st->execute([$idClient]);
        return $st->fetchAll();
    }

    public function lignes(int $idCommande): array
    {
        $st = $this->db->prepare(
            'SELECT l.quantite, l.prix_unitaire, p.designation, p.photo
             FROM ligne_commande l JOIN produit p ON p.reference = l.ref_produit
             WHERE l.id_commande = ?'
        );
        $st->execute([$idCommande]);
        return $st->fetchAll();
    }

    // ---------- Côté admin ----------
    public function tous(?string $statut = null): array
    {
        $sql = 'SELECT c.*, CONCAT(cl.prenom, " ", cl.nom) AS client
                FROM commande c JOIN client cl ON cl.id = c.id_client';
        $params = [];
        if ($statut) {
            $sql .= ' WHERE c.statut = ?';
            $params[] = $statut;
        }
        $st = $this->db->prepare($sql . ' ORDER BY c.date_commande DESC, c.id DESC');
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(
            'SELECT c.*, cl.nom, cl.prenom, cl.email, cl.adresse, cl.telephone
             FROM commande c JOIN client cl ON cl.id = c.id_client WHERE c.id = ?'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function valider(int $id, string $dateLivraison): void
    {
        $this->db->prepare('UPDATE commande SET statut = ?, date_livraison = ? WHERE id = ?')
                 ->execute([self::VALIDEE, $dateLivraison, $id]);
    }

    public function marquerLivree(int $id): void
    {
        $this->db->prepare('UPDATE commande SET statut = ? WHERE id = ?')
                 ->execute([self::LIVREE, $id]);
    }
}
