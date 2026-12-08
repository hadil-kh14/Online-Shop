<?php
class PanierController extends ClientAreaController
{
    // index.php?controller=panier&action=index
    public function index(): void
    {
        $this->render('panier/index', [
            'titre'    => 'Mon panier',
            'connecte' => !empty($_SESSION['client_id']),
        ]);
        //render() est une méthode de la classe Controller qui permet d'afficher une vue. Elle prend en paramètre le nom de la vue à afficher (ici 'panier/index') et un tableau associatif contenant les variables à passer à la vue. Dans ce cas, on passe le titre de la page et un booléen indiquant si l'utilisateur est connecté ou non.
        //on appele view panier pour lafficher 
        //'connecte' => !empty($_SESSION['client_id']) permet de vérifier si l'utilisateur est connecté en vérifiant si la variable de session 'client_id' est définie et non vide. Si elle est définie, cela signifie que l'utilisateur est connecté, sinon il ne l'est pas. elle remplace layout "auth" par "front" pour la vue du panier, car le panier est une page accessible à tous les utilisateurs, qu'ils soient connectés ou non. Le layout "front" est probablement défini dans le fichier "views/layouts/front.php", qui contient la structure HTML de base pour les pages publiques du site, comme l'inclusion des fichiers CSS et JavaScript nécessaires, ainsi que la mise en page générale.
    }

    // POST index.php?controller=panier&action=valider
    public function valider(): void
    {
        $this->requireClient();
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=panier&action=index');
        }

        try {
            $id = (new CommandeModel())->creer((int) $_SESSION['client_id'], $_SESSION['panier'] ?? []); // on crée la commande dans la base de données
            $_SESSION['panier'] = []; // on vide le panier
            $this->flash('success', "Commande n°$id enregistrée. Merci !");
            $this->redirect('index.php?controller=commande&action=mes');
        } catch (RuntimeException $e) {
            //au cas dexeception de type RuntimeException, on affiche un message d'erreur à l'utilisateur et on le redirige vers la page du panier. Cela peut se produire si le panier est vide ou si un produit n'est pas disponible en stock.
            $this->flash('danger', $e->getMessage());
            $this->redirect('index.php?controller=panier&action=index');
        }
    }
}
