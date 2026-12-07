<?php
class CategorieController extends Controller
{
    private CategorieModel $model;

    public function __construct()
    {
        $this->requireAdmin();
        $this->model = new CategorieModel();
    }

    // ---------- LISTE ----------
    public function liste(): void
    {
        $this->render('categorie/liste', [
            'titre'      => 'Catégories',
            'categories' => $this->model->findAll(),
            'recherchePlaceholder' => 'Rechercher une catégorie...',
        ], 'admin');
    }

    // ---------- AJOUTER ----------
    public function ajouter(): void
    {
        $categorie = ['nom' => '', 'description' => ''];
        $erreurs = [];

        if ($this->isPost()) {
            $categorie = $this->lireFormulaire();
            $erreurs = $this->valider($categorie, null);

            if (empty($erreurs)) {
                $this->model->create($categorie['nom'], $categorie['description']);
                $this->flash('success', 'Catégorie ajoutée ✅');
                $this->redirect('index.php?controller=categorie&action=liste');
            }
        }

        $this->render('categorie/form', [
            'titre'       => 'Ajouter une catégorie',
            'categorie'   => $categorie,
            'erreurs'     => $erreurs,
            'modeEdition' => false,
        ], 'admin');
    }

    // ---------- MODIFIER ----------
    public function modifier(): void
    {
        $code = (int) ($_GET['code'] ?? 0);   // (int) convertit "3" en 3 (et "abc" en 0)
        $categorie = $this->model->find($code);

        if (!$categorie) {
            $this->flash('danger', 'Catégorie introuvable.');
            $this->redirect('index.php?controller=categorie&action=liste');
        }

        $erreurs = [];

        if ($this->isPost()) {
            $donnees = $this->lireFormulaire();
            $erreurs = $this->valider($donnees, $code);

            if (empty($erreurs)) {
                $this->model->update($code, $donnees['nom'], $donnees['description']);
                $this->flash('success', 'Catégorie modifiée ✅');
                $this->redirect('index.php?controller=categorie&action=liste');
            }
            $categorie = ['code' => $code] + $donnees;   // réafficher la saisie
        }

        $this->render('categorie/form', [
            'titre'       => 'Modifier la catégorie',
            'categorie'   => $categorie,
            'erreurs'     => $erreurs,
            'modeEdition' => true,
        ], 'admin');
    }

    // ---------- SUPPRIMER ----------
    public function supprimer(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=categorie&action=liste');
        }

        $code = (int) ($_POST['code'] ?? 0);
        $nbProduits = $this->model->countProduits($code);

        if ($nbProduits > 0) {
            // La base mettrait les produits "sans catégorie" : on préfère bloquer
            $this->flash('danger', "Impossible : cette catégorie contient encore $nbProduits produit(s).");
        } else {
            $this->model->delete($code);
            $this->flash('success', 'Catégorie supprimée.');
        }

        $this->redirect('index.php?controller=categorie&action=liste');
    }

    // ---------- OUTILS PRIVÉS ----------
    private function lireFormulaire(): array
    {
        return [
            'nom'         => trim($_POST['nom'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
    }

    // $codeActuel = null en ajout, le code de la catégorie en modification
    private function valider(array $c, ?int $codeActuel): array
    {
        $erreurs = [];

        if ($c['nom'] === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($c['nom']) > 100) {
            $erreurs['nom'] = 'Le nom ne doit pas dépasser 100 caractères.';
        } else {
            $existante = $this->model->findByNom($c['nom']);
            // Doublon, sauf si c'est la catégorie qu'on est justement en train de modifier
            if ($existante && (int) $existante['code'] !== $codeActuel) {
                $erreurs['nom'] = 'Une catégorie porte déjà ce nom.';
            }
        }

        return $erreurs;
    }
}