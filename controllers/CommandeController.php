<?php
class CommandeController extends ClientAreaController
{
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
}
