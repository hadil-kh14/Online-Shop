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
                    ? 'index.php'
                    : 'index.php?controller=panier&action=index');
            }
            $error = 'E-mail ou mot de passe incorrect.';
        }

        $this->render('client/login', ['titre' => 'Connexion', 'error' => $error, 'email' => $email], 'auth');
    }

    public function logout(): void
    {
        unset($_SESSION['client_id'], $_SESSION['client_nom']);
        $this->flash('success', 'Vous êtes déconnecté.');
        $this->redirect('index.php');
    }
}
