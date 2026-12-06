<?php
// Fichier commun à toutes les API (produits.php, panier.php...)

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../core/Model.php';

// Charger automatiquement les Models (ProduitModel, etc.)
spl_autoload_register(function (string $classe) {
    $fichier = __DIR__ . "/../models/$classe.php";
    if (file_exists($fichier)) {
        require $fichier;
    }
});

/**
 * Envoie une réponse JSON et arrête le script.
 * Exemple : repondre(200, true, $produits, '3 produits trouvés');
 */
function repondre(int $codeHttp, bool $succes, $donnees = null, string $message = ''): void
{
    http_response_code($codeHttp);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        ['success' => $succes, 'data' => $donnees, 'message' => $message],
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT   // accents lisibles + JSON bien indenté
    );
    exit;
}