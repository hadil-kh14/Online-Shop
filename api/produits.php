<?php
require_once __DIR__ . '/reponse.php';

// ---------- 1. Seule la méthode GET est autorisée (API en lecture seule) ----------
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    repondre(405, false, null, 'Méthode non autorisée. Utilisez GET.');
}

/**
 * Met un produit dans un format propre pour le JSON :
 * PDO renvoie tout en texte ("120.00", "1") → on convertit en vrais nombres / booléens
 */
function formaterProduit(array $p): array
{
    $enPromo = (bool) $p['en_promo'];
    return [
        'reference'      => (int) $p['reference'],
        'designation'    => $p['designation'],
        'categorie'      => $p['code_categorie'] !== null
                              ? ['code' => (int) $p['code_categorie'], 'nom' => $p['nom_categorie']]
                              : null,
        'prix'           => (float) $p['prix'],
        'en_promo'       => $enPromo,
        'prix_promo'     => $enPromo ? (float) $p['prix_promo'] : null,
        'prix_final'     => (float) ($enPromo ? $p['prix_promo'] : $p['prix']),
        'quantite_stock' => (int) $p['quantite_stock'],
        'en_stock'       => $p['quantite_stock'] > 0,
        'photo'          => $p['photo'] ? 'public/uploads/' . $p['photo'] : null,
    ];
}

try {
    $model = new ProduitModel();

    // ---------- 2. Un seul produit : ?id=3 ----------
    if (isset($_GET['id'])) {
        if (!ctype_digit($_GET['id'])) {
            repondre(400, false, null, "Le paramètre 'id' doit être un nombre entier.");
        }

        $produit = $model->findDetail((int) $_GET['id']);

        if (!$produit || !$produit['disponible']) {
            repondre(404, false, null, 'Produit introuvable.');
        }
        repondre(200, true, formaterProduit($produit), 'Produit trouvé.');
    }

    // ---------- 3. Liste avec filtres ----------
    $filtres = [
        'q'         => trim($_GET['q'] ?? ''),
        'categorie' => $_GET['categorie'] ?? null,
        'promo'     => ($_GET['promo'] ?? '') === '1',
        'tri'       => $_GET['tri'] ?? 'nouveautes',
    ];

    // Vérifier les paramètres numériques avant de les utiliser
    foreach (['categorie', 'prix_min', 'prix_max'] as $param) {
        if (isset($_GET[$param]) && $_GET[$param] !== '') {
            if (!is_numeric($_GET[$param]) || $_GET[$param] < 0) {
                repondre(400, false, null, "Le paramètre '$param' doit être un nombre positif.");
            }
            $filtres[$param] = $_GET[$param];
        }
    }

    // array_map applique formaterProduit à chaque produit de la liste
    $produits = array_map('formaterProduit', $model->rechercher($filtres));

    repondre(200, true, $produits, count($produits) . ' produit(s) trouvé(s).');

} catch (PDOException $e) {
    // On ne montre jamais le détail technique de l'erreur au public
    repondre(500, false, null, 'Erreur serveur. Réessayez plus tard.');
}