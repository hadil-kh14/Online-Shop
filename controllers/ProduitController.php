<?php
class ProduitController extends Controller
{
    // Dossier où sont rangées les photos
    private const DOSSIER_PHOTOS = __DIR__ . '/../public/uploads/';

    private ProduitModel $model;
    private CategorieModel $categorieModel;

    public function __construct()
    {
        $this->requireAdmin();
        $this->model = new ProduitModel();
        $this->categorieModel = new CategorieModel();
    }

    // ---------- LISTE ----------
    public function liste(): void
    {
        $this->render('produit/liste', [
            'titre'                => 'Produits',
            'produits'             => $this->model->findAll(),
            'categories'           => $this->categorieModel->findAll(),   // pour le filtre
            'recherchePlaceholder' => 'Rechercher un produit...',
        ], 'admin');
    }

    // ---------- AJOUTER ----------
    public function ajouter(): void
    {
        $produit = [
            'designation' => '', 'prix' => '', 'quantite_stock' => 0, 'code_categorie' => '',
            'disponible' => true, 'en_promo' => false, 'prix_promo' => '', 'photo' => null,
        ];
        $erreurs = [];

        if ($this->isPost()) {
            $produit = $this->lireFormulaire();
            $produit['photo'] = null;
            $erreurs = $this->valider($produit);

            // On ne traite la photo que si le reste du formulaire est valide
            if (empty($erreurs)) {
                $produit['photo'] = $this->traiterPhoto($erreurs);
            }
            if (empty($erreurs)) {
                $this->model->create($produit);
                $this->flash('success', 'Produit ajouté ✅');
                $this->redirect('index.php?controller=produit&action=liste');
            }
        }

        $this->afficherFormulaire('Ajouter un produit', $produit, $erreurs, false);
    }

    // ---------- MODIFIER ----------
    public function modifier(): void
    {
        $reference = (int) ($_GET['reference'] ?? 0);
        $existant = $this->model->find($reference);

        if (!$existant) {
            $this->flash('danger', 'Produit introuvable.');
            $this->redirect('index.php?controller=produit&action=liste');
        }

        $produit = $existant;
        $erreurs = [];

        if ($this->isPost()) {
            $produit = $this->lireFormulaire();
            $produit['reference'] = $reference;
            $produit['photo'] = $existant['photo'];     // par défaut : on garde l'ancienne photo
            $erreurs = $this->valider($produit);

            if (empty($erreurs)) {
                $nouvellePhoto = $this->traiterPhoto($erreurs);
                if ($nouvellePhoto !== null) {
                    $this->supprimerPhoto($existant['photo']);   // l'ancienne ne sert plus
                    $produit['photo'] = $nouvellePhoto;
                }
            }
            if (empty($erreurs)) {
                $this->model->update($reference, $produit);
                $this->flash('success', 'Produit modifié ✅');
                $this->redirect('index.php?controller=produit&action=liste');
            }
        }

        $this->afficherFormulaire('Modifier le produit', $produit, $erreurs, true);
    }

    // ---------- SUPPRIMER ----------
    public function supprimer(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=produit&action=liste');
        }

        $reference = (int) ($_POST['reference'] ?? 0);
        $produit = $this->model->find($reference);

        if ($produit) {
            try {
                $this->model->delete($reference);
                $this->supprimerPhoto($produit['photo']);
                $this->flash('success', 'Produit supprimé.');
            } catch (PDOException $e) {
                // ligne_commande bloque la suppression (ON DELETE RESTRICT)
                $this->flash('warning', 'Ce produit figure dans des commandes : il ne peut pas être supprimé. '
                    . 'Décochez plutôt « Disponible ».');
            }
        }

        $this->redirect('index.php?controller=produit&action=liste');
    }

    // ================= OUTILS PRIVÉS =================

    private function afficherFormulaire(string $titre, array $produit, array $erreurs, bool $modeEdition): void
    {
        $this->render('produit/form', [
            'titre'       => $titre,
            'produit'     => $produit,
            'erreurs'     => $erreurs,
            'modeEdition' => $modeEdition,
            'categories'  => $this->categorieModel->findAll(),   // pour la liste déroulante
        ], 'admin');
    }

    private function lireFormulaire(): array
    {
        return [
            'designation'    => trim($_POST['designation'] ?? ''),
            'prix'           => str_replace(',', '.', trim($_POST['prix'] ?? '')),   // 12,5 devient 12.5
            'quantite_stock' => trim($_POST['quantite_stock'] ?? '0'),
            'code_categorie' => $_POST['code_categorie'] ?? '',
            // Une case non cochée n'est PAS envoyée : d'où isset()
            'disponible'     => isset($_POST['disponible']),
            'en_promo'       => isset($_POST['en_promo']),
            'prix_promo'     => str_replace(',', '.', trim($_POST['prix_promo'] ?? '')),
        ];
    }

    private function valider(array $p): array
    {
        $erreurs = [];

        if ($p['designation'] === '') {
            $erreurs['designation'] = 'La désignation est obligatoire.';
        } elseif (mb_strlen($p['designation']) > 100) {
            $erreurs['designation'] = '100 caractères maximum.';
        }

        if (!is_numeric($p['prix']) || $p['prix'] <= 0) {
            $erreurs['prix'] = 'Le prix doit être un nombre supérieur à 0.';
        }

        // ctype_digit : uniquement des chiffres (donc entier positif ou 0)
        if (!ctype_digit((string) $p['quantite_stock'])) {
            $erreurs['quantite_stock'] = 'Le stock doit être un nombre entier positif.';
        }

        if (!$this->categorieModel->find((int) $p['code_categorie'])) {
            $erreurs['code_categorie'] = 'Choisissez une catégorie.';
        }

        if ($p['en_promo']) {
            if (!is_numeric($p['prix_promo']) || $p['prix_promo'] <= 0) {
                $erreurs['prix_promo'] = 'Indiquez le prix promo.';
            } elseif (is_numeric($p['prix']) && $p['prix_promo'] >= $p['prix']) {
                $erreurs['prix_promo'] = 'Le prix promo doit être inférieur au prix normal.';
            }
        }

        return $erreurs;
    }

    /**
     * Gère la photo envoyée.
     * Renvoie le nom du fichier enregistré, ou null si aucune photo n'a été envoyée.
     * En cas de problème, ajoute un message dans $erreurs (le & permet de modifier le tableau).
     */
    private function traiterPhoto(array &$erreurs): ?string
    {
        $fichier = $_FILES['photo'] ?? null;

        // Aucun fichier choisi : pas une erreur (la photo est facultative)
        if (!$fichier || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            $erreurs['photo'] = "Erreur lors de l'envoi du fichier.";
            return null;
        }
        if ($fichier['size'] > 2 * 1024 * 1024) {
            $erreurs['photo'] = 'La photo ne doit pas dépasser 2 Mo.';
            return null;
        }

        // Vérifier le VRAI type du fichier (pas juste son extension)
        $typesAcceptes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);

        if (!isset($typesAcceptes[$type])) {
            $erreurs['photo'] = 'Formats acceptés : JPG, PNG, WEBP.';
            return null;
        }

        // Nom unique et sûr, ex. prod_9f2a4c1b7e3d6a80.jpg
        $nom = 'prod_' . bin2hex(random_bytes(8)) . '.' . $typesAcceptes[$type];

        if (!move_uploaded_file($fichier['tmp_name'], self::DOSSIER_PHOTOS . $nom)) {
            $erreurs['photo'] = "Impossible d'enregistrer la photo.";
            return null;
        }

        return $nom;
    }

    private function supprimerPhoto(?string $nom): void
    {
        if ($nom) {
            // basename() garde seulement le nom du fichier : ça empêche de sortir du dossier
            $chemin = self::DOSSIER_PHOTOS . basename($nom);
            if (is_file($chemin)) {
                unlink($chemin);   // unlink = supprimer un fichier
            }
        }
    }
}