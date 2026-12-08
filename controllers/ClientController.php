<?php
class ClientController extends Controller
{
    // index.php?controller=client&action=register
    public function register(): void
    {
        $old = [];
        $errors = [];

        if ($this->isPost()) {
            $old = [
                'nom'       => trim($_POST['nom'] ?? ''),
                'prenom'    => trim($_POST['prenom'] ?? ''),
                'email'     => trim($_POST['email'] ?? ''),
                'adresse'   => trim($_POST['adresse'] ?? ''),
                'telephone' => trim($_POST['telephone'] ?? ''),
            ];
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm'] ?? '';
            $model    = new ClientModel();

            if ($old['nom'] === '')    $errors[] = 'Le nom est obligatoire.';
            if ($old['prenom'] === '') $errors[] = 'Le prénom est obligatoire.';
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Adresse e-mail invalide.';
            } elseif ($model->findByEmail($old['email'])) {
                $errors[] = 'Cette adresse e-mail est déjà utilisée.';
            }
            if ($old['adresse'] === '') $errors[] = "L'adresse de livraison est obligatoire.";
            if (!preg_match('/^[0-9 +]{8,15}$/', $old['telephone'])) {
                $errors[] = 'Téléphone invalide (8 à 15 chiffres).';
            }
            if (strlen($password) < 6)  $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
            if ($password !== $confirm) $errors[] = 'Les mots de passe ne correspondent pas.';

            if (!$errors) {
                $model->create($old + ['password' => $password]);
                $this->flash('success', 'Compte créé. Vous pouvez vous connecter.');
                $this->redirect('index.php?controller=client&action=login');
            }
        }

        $this->render('client/register', ['titre' => 'Inscription', 'old' => $old, 'errors' => $errors], 'auth');
        //auth in render() est le nom du layout à utiliser pour la vue d'inscription. Cela signifie que la vue d'inscription sera affichée à l'intérieur du layout "auth", qui est probablement un layout spécifique pour les pages d'authentification (connexion et inscription). Le layout "auth" peut contenir des éléments communs tels que l'en-tête, le pied de page, ou des styles spécifiques pour les pages d'authentification.
        //render() prend par defaut le layout "front" si on ne lui passe pas de paramètre. Donc ici, on utilise le layout "auth" pour la vue d'inscription.
        //layout "auth" est probablement défini dans le fichier "views/layouts/auth.php", qui contient la structure HTML de base pour les pages d'authentification, comme l'inclusion des fichiers CSS et JavaScript nécessaires, ainsi que la mise en page générale.
    }

    // index.php?controller=client&action=login
    public function login(): void
    {
        $error = null;
        $email = '';

        if ($this->isPost()) {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $client   = (new ClientModel())->findByEmail($email);

            if ($client && password_verify($password, $client['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['client_id']  = (int) $client['id'];
                $_SESSION['client_nom'] = $client['prenom'];
                $this->flash('success', 'Bienvenue ' . $client['prenom'] . ' !');
                $this->redirect(empty($_SESSION['panier'])
                    ? 'index.php' //continuer mes achats -> vers lacceil boutique
                    : 'index.php?controller=panier&action=index') ;// si le panier est vide, on va à l'accueil, sinon on va au panier;
            }
            $error = 'E-mail ou mot de passe incorrect.';
        }

        $this->render('client/login', ['titre' => 'Connexion', 'error' => $error, 'email' => $email], 'auth');
    }

    public function logout(): void
    {
        unset($_SESSION['client_id'], $_SESSION['client_nom']);
        // On peut aussi faire session_destroy() pour supprimer toute la session, mais ici on ne veut supprimer que les informations de connexion du client.
        $this->flash('success', 'Vous êtes déconnecté.');
        $this->redirect('index.php');
    }
}
