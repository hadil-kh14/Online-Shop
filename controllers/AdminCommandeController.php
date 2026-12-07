<?php
// URL : index.php?controller=adminCommande&action=liste
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

class AdminCommandeController extends Controller
{
    public function liste(): void
    {
        $this->requireAdmin();
        $statut = $_GET['statut'] ?? '';
        if (!in_array($statut, [CommandeModel::EN_ATTENTE, CommandeModel::VALIDEE, CommandeModel::LIVREE], true)) {
            $statut = '';
        }
        $this->render('admin/commandes/liste', [
            'titre'     => 'Commandes',
            'commandes' => (new CommandeModel())->tous($statut ?: null),
            'statut'    => $statut,
        ], 'admin');
    }

    public function detail(): void
    {
        $this->requireAdmin();
        $model = new CommandeModel();
        $id = (int) ($_GET['id'] ?? 0);
        $commande = $model->find($id);
        if (!$commande) {
            $this->flash('danger', 'Commande introuvable.');
            $this->redirect('index.php?controller=adminCommande&action=liste');
        }
        $this->render('admin/commandes/detail', [
            'titre'    => 'Commande n°' . $id,
            'commande' => $commande,
            'lignes'   => $model->lignes($id),
        ], 'admin');
    }

    // POST : date de livraison + statut "validée" + e-mail
    public function valider(): void
    {
        $this->requireAdmin();
        $id   = (int) ($_POST['id'] ?? 0);
        $date = $_POST['date_livraison'] ?? '';
        $back = 'index.php?controller=adminCommande&action=detail&id=' . $id;

        $d = DateTime::createFromFormat('Y-m-d', $date);
        if (!$this->isPost() || !$d || $d->format('Y-m-d') !== $date) {
            $this->flash('danger', 'Date de livraison invalide.');
            $this->redirect($back);
        }

        $model    = new CommandeModel();
        $commande = $model->find($id);
        if (!$commande || $commande['statut'] !== CommandeModel::EN_ATTENTE) {
            $this->flash('danger', "Cette commande ne peut pas être validée.");
            $this->redirect($back);
        }

        $model->valider($id, $date);

        $erreur = $this->envoyerMail($commande, $model->lignes($id), $date);
        if ($erreur === null) {
            $this->flash('success', 'Commande validée, e-mail envoyé au client.');
        } else {
            $this->flash('warning', "Commande validée, mais l'e-mail n'a pas pu être envoyé : $erreur");
        }
        $this->redirect($back);
    }

    public function livrer(): void
    {
        $this->requireAdmin();
        $id = (int) ($_POST['id'] ?? 0);
        if ($this->isPost()) {
            (new CommandeModel())->marquerLivree($id);
            $this->flash('success', 'Commande marquée comme livrée.');
        }
        $this->redirect('index.php?controller=adminCommande&action=detail&id=' . $id);
    }

    /** Retourne null si OK, sinon le message d'erreur. */
    private function envoyerMail(array $commande, array $lignes, string $date): ?string
    {
        $dir = __DIR__ . '/../libs/PHPMailer/';
        if (!file_exists($dir . 'PHPMailer.php')) {
            return 'PHPMailer non installé (dossier libs/PHPMailer).';
        }
        require_once $dir . 'Exception.php';
        require_once $dir . 'PHPMailer.php';
        require_once $dir . 'SMTP.php';
        $c = require __DIR__ . '/../config/config.php';

        $liste = '';
        foreach ($lignes as $l) {
            $liste .= '<li>' . htmlspecialchars($l['designation']) . ' × ' . (int) $l['quantite'] . '</li>';
        }
        $dateFr = (new DateTime($date))->format('d/m/Y');

        try {
            $m = new PHPMailer(true);
            $m->isSMTP();
            $m->Host       = 'smtp.gmail.com';
            $m->SMTPAuth   = true;
            $m->Username   = $c['mail_user'];
            $m->Password   = $c['mail_pass'];   // mot de passe d'application Gmail
            $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $m->Port       = 587;
            $m->CharSet    = 'UTF-8';

            $m->setFrom($c['mail_user'], 'Boutique en ligne');
            $m->addAddress($commande['email'], $commande['prenom'] . ' ' . $commande['nom']);
            $m->isHTML(true);
            $m->Subject = 'Votre commande n°' . $commande['id'] . ' est validée';
            $m->Body    = '<p>Bonjour ' . htmlspecialchars($commande['prenom']) . ',</p>'
                . '<p>Votre commande n°' . (int) $commande['id'] . ' a été validée.</p>'
                . '<ul>' . $liste . '</ul>'
                . '<p><strong>Total : ' . number_format($commande['total'], 2, ',', ' ') . ' DT</strong></p>'
                . '<p>Livraison prévue le <strong>' . $dateFr . '</strong> à l\'adresse : '
                . htmlspecialchars($commande['adresse']) . '.</p><p>Merci de votre confiance !</p>';
            $m->send();
            return null;
        } catch (MailException $e) {
            return $e->getMessage();
        }
    }
}
