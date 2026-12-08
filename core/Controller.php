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
    //render() est une méthode protégée qui permet d'afficher une vue spécifique à l'intérieur d'un layout. Elle prend trois paramètres : le nom de la vue, un tableau de données à passer à la vue, et le nom du layout à utiliser. La méthode utilise extract() pour transformer les clés du tableau de données en variables accessibles dans la vue. Ensuite, elle utilise ob_start() pour capturer le contenu HTML généré par la vue, puis ob_get_clean() pour récupérer ce contenu dans la variable $content. Enfin, elle inclut le fichier de layout correspondant, qui affichera l'en-tête, le contenu de la vue et le pied de page.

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
        //si elle etait fausse, cela signifie que la requête n'est pas de type POST, donc le formulaire n'a pas été soumis. Dans ce cas, on peut afficher le formulaire vide ou avec les valeurs précédemment saisies par l'utilisateur. Si elle est vraie, cela signifie que le formulaire a été soumis et que l'on peut traiter les données envoyées.
        //si elle etait GET on recupere les données de l'URL (ex: index.php?controller=client&action=login) et on affiche le formulaire de connexion. Si elle est POST, on récupère les données du formulaire (ex: email et mot de passe) et on les traite pour vérifier si l'utilisateur peut se connecter
        //on recupere dans ce cas nom avec GET par exemple index.php?controller=client&action=login&nom=John. On peut donc afficher le formulaire avec le nom pré-rempli. Si elle est POST, on récupère les données du formulaire (ex: email et mot de passe) et on les traite pour vérifier si l'utilisateur peut se connecter
        //cette methode permet de savoir si la requête est de type POST, ce qui indique que le formulaire a été soumis. Si c'est le cas, elle retourne true, sinon false.
    }


        // Range un message dans la session ; il s'affichera sur la page suivante
    protected function flash(string $type, string $message): void
    {
        // $type = 'success' (vert), 'danger' (rouge), 'warning' (orange)
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}