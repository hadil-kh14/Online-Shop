<?php
// Le panier vit dans $_SESSION['panier'] = [ reference => quantite ].
// Ce modèle ne sert qu'à lire les infos produits (prix, stock, photo...) depuis la BD.
class PanierModel extends Model
{
    public function produit(int $reference): ?array
    {
        $st = $this->db->prepare(
            'SELECT reference, designation, photo, quantite_stock, disponible,
                    IF(en_promo = 1, prix_promo, prix) AS prix_final
             FROM produit WHERE reference = ?'
        );
        $st->execute([$reference]);
        return $st->fetch() ?: null;
    }

    /** Transforme le panier de session en lignes détaillées + total. */
    public function detail(array $panier): array
    {
        $lignes = [];
        $total  = 0.0;
        $count  = 0;

        foreach ($panier as $ref => $qte) {
            $p = $this->produit((int) $ref);
            if (!$p || !$p['disponible']) {
                continue; // produit supprimé ou désactivé depuis
            }
            $sousTotal = $p['prix_final'] * $qte;
            $lignes[] = [
                'reference'     => (int) $p['reference'],
                'designation'   => $p['designation'],
                'photo'         => $p['photo'],
                'prix_unitaire' => (float) $p['prix_final'],
                'quantite'      => (int) $qte,
                'stock'         => (int) $p['quantite_stock'],
                'sous_total'    => round($sousTotal, 2),
            ];
            $total += $sousTotal;
            $count += $qte;
        }
        return ['lignes' => $lignes, 'total' => round($total, 2), 'count' => $count];
    }
}
