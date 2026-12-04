<?php
class CategorieController extends Controller
{
    private CategorieModel $model;

    public function __construct()
    {
        $this->requireAdmin();               // tout ce controller est réservé à l'admin
        $this->model = new CategorieModel();
    }

    // ---------- LISTE ----------
    public function liste(): void
    {
        $this->render('categorie/liste', [
            'titre'      => 'Catégories',
            'categories' => $this->model->findAll(),
        ], 'admin');
    }

    // ---------- AJOUTER ----------
    public function ajouter(): void
    {
        $categorie = ['code' => '', 'nom' => '', 'description' => ''];
        $erreurs = [];

        if ($this->isPost()) {
            $categorie = $this->lireFormulaire();
            $erreurs = $this->valider($categorie, true);

            if (empty($erreurs)) {
                $this->model->create($categorie['code'], $categorie['nom'], $categorie['description']);
                $this->flash('success', 'Catégorie ajoutée ✅');
                $this->redirect('index.php?controller=categorie&action=liste');
            }
        }

        $this->render('categorie/form', [
            'titre'     => 'Ajouter une catégorie',
            'categorie' => $categorie,
            'erreurs'   => $erreurs,
            'modeEdition' => false,
        ], 'admin');
    }

    // ---------- MODIFIER ----------
    public function modifier(): void
    {
        $code = $_GET['code'] ?? '';
        $categorie = $this->model->find($code);

        if (!$categorie) {
            $this->flash('danger', 'Catégorie introuvable.');
            $this->redirect('index.php?controller=categorie&action=liste');
        }

        $erreurs = [];

        if ($this->isPost()) {
            $donnees = $this->lireFormulaire();
            $donnees['code'] = $code;        // on garde le code d'origine
            $erreurs = $this->valider($donnees, false);

            if (empty($erreurs)) {
                $this->model->update($code, $donnees['nom'], $donnees['description']);
                $this->flash('success', 'Catégorie modifiée ✅');
                $this->redirect('index.php?controller=categorie&action=liste');
            }
            $categorie = $donnees;           // réafficher ce que l'admin a tapé
        }

        $this->render('categorie/form', [
            'titre'     => 'Modifier la catégorie',
            'categorie' => $categorie,
            'erreurs'   => $erreurs,
            'modeEdition' => true,
        ], 'admin');
    }

    // ---------- SUPPRIMER ----------
    public function supprimer(): void
    {
        // Suppression seulement par formulaire POST, jamais par un simple lien
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=categorie&action=liste');
        }

        try {
            $this->model->delete($_POST['code'] ?? '');
            $this->flash('success', 'Catégorie supprimée.');
        } catch (PDOException $e) {
            // Erreur 23000 = la catégorie contient encore des produits (clé étrangère)
            $this->flash('danger', 'Impossible : cette catégorie contient encore des produits.');
        }

        $this->redirect('index.php?controller=categorie&action=liste');
    }

    // ---------- OUTILS PRIVÉS ----------
    private function lireFormulaire(): array
    {
        return [
            'code'        => strtoupper(trim($_POST['code'] ?? '')),
            'nom'         => trim($_POST['nom'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
    }

    private function valider(array $c, bool $estNouveau): array
    {
        $erreurs = [];

        if ($estNouveau) {
            if (!preg_match('/^[A-Z0-9_]{2,20}$/', $c['code'])) {
                $erreurs['code'] = 'Le code doit contenir 2 à 20 lettres, chiffres ou _.';
            } elseif ($this->model->find($c['code'])) {
                $erreurs['code'] = 'Ce code existe déjà.';
            }
        }
        if ($c['nom'] === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($c['nom']) > 100) {
            $erreurs['nom'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        return $erreurs;
    }
}