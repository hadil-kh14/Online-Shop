<?php
// Base des controllers réservés aux clients connectés (même idée que requireAdmin()).
abstract class ClientAreaController extends Controller
{
    protected function requireClient(): void
    {
        if (empty($_SESSION['client_id'])) {
            $this->flash('warning', 'Connectez-vous pour continuer.');
            $this->redirect('index.php?controller=client&action=login');
        }
    }
}
