<?php
class StatistiqueModel extends Model
{
    // Exécute une requête qui renvoie UNE seule valeur
    private function valeur(string $sql): float
    {
        return (float) $this->db->query($sql)->fetchColumn();
    }

    // Les chiffres des cartes, réunis dans un seul tableau
    public function resume(): array
    {
        return [
            'produits'   => (int) $this->valeur('SELECT COUNT(*) FROM produit'),
            'categories' => (int) $this->valeur('SELECT COUNT(*) FROM categorie'),
            'clients'    => (int) $this->valeur('SELECT COUNT(*) FROM client'),
            'commandes'  => (int) $this->valeur('SELECT COUNT(*) FROM commande'),
            'en_attente' => (int) $this->valeur("SELECT COUNT(*) FROM commande WHERE statut = 'en attente'"),
            // Chiffre d'affaires = commandes validées ou livrées (pas celles en attente)
            'chiffre_affaires' => $this->valeur(
                "SELECT COALESCE(SUM(total), 0) FROM commande WHERE statut IN ('validée', 'livrée')"
            ),
        ];
    }

    // Produits dont le stock est faible (5 ou moins), les plus urgents d'abord
    public function stockFaible(int $seuil = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT reference, designation, quantite_stock
             FROM produit
             WHERE quantite_stock <= ?
             ORDER BY quantite_stock ASC'
        );
        $stmt->execute([$seuil]);
        return $stmt->fetchAll();
    }

    // Les dernières commandes, avec le nom du client
    public function dernieresCommandes(int $nombre = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.date_commande, c.statut, c.total, cl.nom, cl.prenom
             FROM commande c
             JOIN client cl ON cl.id = c.id_client
             ORDER BY c.date_commande DESC
             LIMIT ?'
        );
        // LIMIT exige un vrai entier : on le précise avec PDO::PARAM_INT
        $stmt->bindValue(1, $nombre, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}