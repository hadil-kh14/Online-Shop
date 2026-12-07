<?php
class AdminController extends Controller
{
    // index.php?controller=admin&action=login
    public function login(): void
    {
        // Déjà connecté ? Inutile de revoir le formulaire
        if (!empty($_SESSION['admin_id'])) {
            $this->redirect('index.php?controller=admin&action=dashboard');
        }

        $erreur = null;

        if ($this->isPost()) {
            // trim() enlève les espaces au début et à la fin
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $erreur = 'Veuillez remplir tous les champs.';
            } else {
                $admin = (new AdminModel())->findByEmail($email);

                if ($admin && password_verify($password, $admin['password_hash'])) {
                    session_regenerate_id(true);   // sécurité : nouvel identifiant de session
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $this->redirect('index.php?controller=admin&action=dashboard');
                }
                // Même message que l'e-mail ou le mot de passe soit faux :
                // on ne révèle pas lequel des deux est incorrect
                $erreur = 'E-mail ou mot de passe incorrect.';
            }
        }

        $this->render('admin/login', [
            'titre'  => 'Connexion admin',
            'erreur' => $erreur,
            'email'  => $email ?? '',
        ], 'auth');  // Utilise le layout auth.php au lieu de front
    }

    // index.php?controller=admin&action=logout
    public function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['admin_email']);
        $this->redirect('index.php?controller=admin&action=login');
    }

    // index.php?controller=admin&action=dashboard
        public function dashboard(): void
    {
        $this->requireAdmin();
        $stats = new StatistiqueModel();

        $this->render('admin/dashboard', [
            'titre'      => 'Tableau de bord',
            'resume'     => $stats->resume(),
            'stockFaible' => $stats->stockFaible(),
            'commandes'  => $stats->dernieresCommandes(),
            'ca'          => $stats->caSemaine(),  // Chiffre d'affaires par jour sur les 7 derniers jours
        ], 'admin');
    }
}