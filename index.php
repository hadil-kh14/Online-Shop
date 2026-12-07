<?php
session_start();   // nécessaire pour la connexion admin et le panier

date_default_timezone_set('Africa/Tunis'); // pour que date() et date_create() donnent l'heure de Tunis 

require __DIR__ . '/config/Database.php';
require __DIR__ . '/core/Model.php';
require __DIR__ . '/core/Controller.php';

// Chargement automatique : quand PHP rencontre "ProduitModel",
// il va chercher models/ProduitModel.php tout seul
spl_autoload_register(function (string $class) {
    foreach (['controllers', 'models'] as $dir) {
        $file = __DIR__ . "/$dir/$class.php";
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

// 1. Lire l'URL : ?controller=produit&action=liste
$controller = $_GET['controller'] ?? 'home';
$action     = $_GET['action'] ?? 'index';

// 2. Sécurité : on n'accepte que des lettres
//    (sinon quelqu'un pourrait taper ?controller=../../xxx)
if (!preg_match('/^[a-zA-Z]+$/', $controller) || !preg_match('/^[a-zA-Z]+$/', $action)) {
    http_response_code(400);
    exit('Requête invalide');
}

// 3. "produit" devient "ProduitController"
$className = ucfirst($controller) . 'Controller';

// 4. Si le controller ou la méthode n'existe pas : page 404
if (!class_exists($className) || !method_exists($className, $action)) {
    http_response_code(404);
    exit('Page introuvable');
}

// 5. On crée le controller et on appelle l'action
(new $className())->$action();