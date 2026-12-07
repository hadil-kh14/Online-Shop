<?php
/**
 * API REST du panier (session).
 *   GET  api/panier.php                         -> consulter
 *   POST api/panier.php  {action:add,    reference, quantite}
 *   POST api/panier.php  {action:update, reference, quantite}
 *   POST api/panier.php  {action:remove, reference}
 *   POST api/panier.php  {action:clear}
 * Réponse : { success, data, message }   data = { lignes, total, count }
 */
session_start();
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/../config/Database.php';
require __DIR__ . '/../core/Model.php';
require __DIR__ . '/../models/PanierModel.php';

function reponse(bool $success, $data = null, string $message = '', int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $model  = new PanierModel();
    $input  = json_decode(file_get_contents('php://input'), true) ?? [];
    $method = $_SERVER['REQUEST_METHOD'];

    if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    $panier = &$_SESSION['panier'];

    if ($method === 'GET') {
        reponse(true, $model->detail($panier));
    }
    if ($method !== 'POST') {
        reponse(false, null, 'Méthode non autorisée.', 405);
    }

    $action = $input['action'] ?? '';
    $ref    = (int) ($input['reference'] ?? 0);
    $qte    = (int) ($input['quantite'] ?? 1);
    $message = '';

    switch ($action) {
        case 'add':
        case 'update':
            $p = $model->produit($ref);
            if (!$p || !$p['disponible'] || $p['quantite_stock'] < 1) {
                reponse(false, null, 'Produit indisponible.', 400);
            }
            $nouvelle = $action === 'add' ? ($panier[$ref] ?? 0) + max(1, $qte) : $qte;

            if ($nouvelle <= 0) {
                unset($panier[$ref]);
                $message = 'Produit retiré du panier.';
            } else {
                if ($nouvelle > $p['quantite_stock']) {
                    $nouvelle = (int) $p['quantite_stock'];
                    $message  = 'Quantité limitée au stock disponible (' . $nouvelle . ').';
                } else {
                    $message = $action === 'add' ? 'Produit ajouté au panier.' : 'Quantité mise à jour.';
                }
                $panier[$ref] = $nouvelle;
            }
            break;

        case 'remove':
            unset($panier[$ref]);
            $message = 'Produit retiré du panier.';
            break;

        case 'clear':
            $panier = [];
            $message = 'Panier vidé.';
            break;

        default:
            reponse(false, null, 'Action inconnue.', 400);
    }

    reponse(true, $model->detail($panier), $message);

} catch (Throwable $e) {
    reponse(false, null, 'Erreur serveur.', 500);
}
