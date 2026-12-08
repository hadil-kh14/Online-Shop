<?php
class CommandeController extends ClientAreaController
{
    // ===================== CÔTÉ CLIENT (Nour) =====================
    // index.php?controller=commande&action=mes
    public function mes(): void
    {
        $this->requireClient();
        $model = new CommandeModel();

        $commandes = $model->parClient((int) $_SESSION['client_id']);
        foreach ($commandes as &$c) {
            $c['lignes'] = $model->lignes((int) $c['id']);
        }
        unset($c);

        $this->render('commande/mes_commandes', ['titre' => 'Mes commandes', 'commandes' => $commandes]);
    }

    // ===================== CÔTÉ ADMIN =====================
    // index.php?controller=adminCommande&action=liste
    public function liste(): void
    {
        $this->requireAdmin();
        $model = new CommandeModel();

        $this->render('commande/liste', [
            'titre'                => 'Commandes',
            'recherchePlaceholder' => 'Rechercher une commande...',
            'commandes'            => $model->tous(),
        ], 'admin');
    }

    // index.php?controller=adminCommande&action=detail&id=5
    public function detail(): void
    {
        $this->requireAdmin();
        $model = new CommandeModel();

        $commande = $model->find((int) ($_GET['id'] ?? 0));
        if (!$commande) {
            http_response_code(404);
            exit('Commande introuvable');
        }

        $this->render('commande/detail', [
            'titre'                => 'Commande #' . $commande['id'],
            'recherchePlaceholder' => 'Rechercher...',
            'commande'             => $commande,
            'lignes'               => $model->lignes((int) $commande['id']),
        ], 'admin');
    }

    // POST : en attente -> validée (avec date de livraison)
    public function valider(): void
    {
        $this->requireAdmin();
        $id   = (int) ($_POST['id'] ?? 0);
        $date = $_POST['date_livraison'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0 && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            (new CommandeModel())->valider($id, $date);
        }
        header('Location: index.php?controller=commande&action=detail&id=' . $id);
        exit;
    }

    // POST : validée -> livrée
    public function livrer(): void
    {
        $this->requireAdmin();
        $id = (int) ($_POST['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
            (new CommandeModel())->marquerLivree($id);
        }
        header('Location: index.php?controller=commande&action=detail&id=' . $id);
        exit;
    }
}