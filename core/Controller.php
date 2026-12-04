<?php
abstract class Controller
{
    /**
     * Affiche une vue à l'intérieur d'un layout.
     * Exemple : $this->render('home/index', ['titre' => 'Accueil']);
     */
    protected function render(string $view, array $data = [], string $layout = 'front'): void
    {
        extract($data);   // ['titre' => 'Accueil'] devient la variable $titre

        ob_start();       // on "capture" le HTML de la vue au lieu de l'afficher
        require __DIR__ . "/../views/$view.php";
        $content = ob_get_clean();   // le HTML de la vue est maintenant dans $content

        // le layout affiche l'en-tête, puis $content, puis le pied de page
        require __DIR__ . "/../views/layouts/$layout.php";
    }

    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }


        // À appeler au début de chaque page réservée à l'admin
    protected function requireAdmin(): void
    {
        if (empty($_SESSION['admin_id'])) {
            $this->redirect('index.php?controller=admin&action=login');
        }
    }

    // Vrai si le formulaire a été envoyé (et pas juste affiché)
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }


        // Range un message dans la session ; il s'affichera sur la page suivante
    protected function flash(string $type, string $message): void
    {
        // $type = 'success' (vert), 'danger' (rouge), 'warning' (orange)
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}