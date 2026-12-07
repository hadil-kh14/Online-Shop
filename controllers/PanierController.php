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
    }

    // POST index.php?controller=panier&action=valider
    public function valider(): void
    {
        $this->requireClient();
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=panier&action=index');
        }

        try {
            $id = (new CommandeModel())->creer((int) $_SESSION['client_id'], $_SESSION['panier'] ?? []);
            $_SESSION['panier'] = [];
            $this->flash('success', "Commande n°$id enregistrée. Merci !");
            $this->redirect('index.php?controller=commande&action=mes');
        } catch (RuntimeException $e) {
            $this->flash('danger', $e->getMessage());
            $this->redirect('index.php?controller=panier&action=index');
        }
    }
}
