# Partie Nour : côté commandes

Projet TLI2 – Boutique en ligne (ENIS – GI2 – AU 2026/2027)

Cette partie couvre le parcours du client après le catalogue (inscription, panier, commande, suivi) et le côté administrateur pour traiter les commandes (liste, validation, e-mail).

---

## 1. Installation rapide

1. Démarrer **Apache** et **MySQL** dans XAMPP.
2. Importer `database/boutique.sql` puis `database/donnees_test.sql` dans phpMyAdmin (base `boutique`).
3. Copier `config/config.example.php` en `config/config.php`, puis renseigner :
   - `db_host`, `db_name`, `db_user`, `db_pass` (par défaut XAMPP : `localhost`, `boutique`, `root`, vide)
   - `mail_user` : l'adresse Gmail qui envoie les e-mails
   - `mail_pass` : le **mot de passe d'application** Gmail (16 caractères)
4. PHPMailer est dans `libs/PHPMailer/` (ou `vendor/` si installé avec Composer).
5. Ouvrir `http://localhost/PROJET_FPHP/Online-Shop/`.

http://localhost/Online-Shop/index.php?controller=admin&action=login
Compte admin de test : `admin@shop.tn` / `admin123`.

---

## 2. Mes fichiers

### Contrôleurs (`controllers/`)

| Fichier | Rôle |
|---|---|
| `ClientController.php` | `register()` inscription, `login()` connexion, `logout()` déconnexion | appelle clienModel
| `ClientAreaController.php` | Classe de base avec `requireClient()` : renvoie vers la connexion si aucun client n'est connecté | index.php?controller=commande&action=mes pour essayer 
| `PanierController.php` | `index()` affiche la page panier, `valider()` crée la      commande | on appelle la methode creer de CommandeModel $this->redirect('index.php?controller=commande&action=mes'); envoie vers CommandeController
| `CommandeController.php` | `mes()` affiche l'historique des commandes du client |
| `AdminCommandeController.php` | `liste()`, `detail()`, `valider()` (date de livraison + e-mail), `livrer()` |

### Modèles (`models/`)

| Fichier | Rôle |
|---|---|
| `ClientModel.php` | `findByEmail()`, `findById()`, `create()` (mot de passe haché) |
| `PanierModel.php` | `produit()` lit prix, stock et disponibilité d'un produit ; `detail()` transforme le panier de session en lignes avec sous-totaux, total et compteur |
| `CommandeModel.php` | `creer()` (transaction), `parClient()`, `lignes()`, `tous()`, `find()`, `valider()`, `marquerLivree()` |

### API et JavaScript

| Fichier | Rôle |
|---|---|
| `api/panier.php` | API REST du panier en JSON : `{ success, data, message }` |
| `public/js/panier.js` | Bouton « Ajouter au panier », compteur de la navbar, page panier dynamique, notifications (toasts) |

### Vues (`views/`)

| Fichier | Rôle |
|---|---|
| `client/register.php`, `client/login.php` | Formulaires d'inscription et de connexion (layout `auth`) |
| `panier/index.php` | Page panier (contenu dessiné par `panier.js`) |
| `commande/mes_commandes.php` | Historique et statuts des commandes du client |
| `admin/commandes/liste.php` | Liste des commandes avec filtre par statut |
| `admin/commandes/detail.php` | Détail d'une commande, formulaire de validation, bouton « livrée » |
| `partials/navbar.php` | Barre de navigation client avec l'icône panier et son compteur |

### Style

| Fichier | Rôle |
|---|---|
| `public/css/commandes.css` | Styles des pages commandes, panier et statuts (utilise les variables de `theme.css`) |

---

## 3. Ordre d'exécution dans le site

Toutes les pages passent d'abord par `index.php` : il démarre la session, charge `Database`, `Model` et `Controller`, lit `?controller=...&action=...`, crée `NomController` et appelle la méthode. L'API du panier (`api/panier.php`) est appelée directement par JavaScript, sans passer par `index.php`.

### Étape 1 – Inscription
`index.php?controller=client&action=register`
1. `index.php` → `ClientController::register()`
2. En GET : affiche `views/client/register.php`
3. En POST : validation des champs, `ClientModel::findByEmail()` (e-mail unique), puis `ClientModel::create()` avec `password_hash`
4. Message flash + redirection vers la connexion

### Étape 2 – Connexion
`index.php?controller=client&action=login`
1. `ClientController::login()` → `ClientModel::findByEmail()`
2. `password_verify()` compare le mot de passe avec le hash
3. Si correct : `session_regenerate_id(true)` puis `$_SESSION['client_id']` et `$_SESSION['client_nom']`
4. Redirection vers le panier si celui-ci n'est pas vide, sinon vers l'accueil

### Étape 3 – Ajouter au panier
Depuis une carte produit (`carte_produit.php`, partie de Hadil) ou la page détail :
1. Clic sur le bouton de classe `btn-ajouter-panier` → `panier.js` appelle `fetch` en POST sur `api/panier.php` avec `{ action: "add", reference, quantite }`
2. `api/panier.php` démarre la session, appelle `PanierModel::produit()` (produit disponible et stock), met à jour `$_SESSION['panier']`
3. L'API répond en JSON ; `panier.js` met à jour le compteur `#cart-count` et affiche un toast

### Étape 4 – Page panier
`index.php?controller=panier&action=index`
1. `PanierController::index()` affiche `views/panier/index.php`
2. `panier.js` appelle `api/panier.php` en GET et dessine le tableau (produit, prix, quantité, montant, total)
3. Changer une quantité ou supprimer une ligne : nouvel appel POST (`update` ou `remove`), puis le tableau est redessiné

### Étape 5 – Validation de la commande
Bouton « Valider la commande » (formulaire POST) → `index.php?controller=panier&action=valider`
1. `PanierController::valider()` vérifie le client connecté (`requireClient()`) et que la requête est un POST
2. `CommandeModel::creer()` dans une **transaction** :
   - `SELECT ... FOR UPDATE` : vérifie stock et disponibilité de chaque produit
   - `INSERT` dans `commande` (statut « en attente », total calculé)
   - `INSERT` dans `ligne_commande` (avec le prix unitaire du moment) et `UPDATE` du stock
   - `COMMIT` ; en cas d'erreur : `ROLLBACK`
3. Le panier est vidé, puis redirection vers « Mes commandes »
4. Si le stock est insuffisant : message d'erreur et retour au panier, rien n'est enregistré

### Étape 6 – Mes commandes
`index.php?controller=commande&action=mes`
1. `CommandeController::mes()` → `CommandeModel::parClient()` puis `lignes()` pour chaque commande
2. Affichage dans `views/commande/mes_commandes.php` (statut, date de livraison, total)

### Étape 7 – Back-office : traiter les commandes
Connexion admin, puis :
1. `index.php?controller=adminCommande&action=liste` : toutes les commandes, filtre `&statut=en attente | validée | livrée`
2. `...&action=detail&id=N` : client, lignes, total
3. `...&action=valider` (POST) : date de livraison obligatoire, statut « validée », puis e-mail au client avec PHPMailer (SMTP Gmail, port 587, STARTTLS)
4. `...&action=livrer` (POST) : statut « livrée »

---

## 4. Données utilisées

| Élément | Détail |
|---|---|
| Tables | `client`, `commande`, `ligne_commande` ; lecture et mise à jour de `produit` (stock) |
| Statuts | `en attente` → `validée` → `livrée` (constantes dans `CommandeModel`) |
| Clés de session | `client_id`, `client_nom`, `panier` (`[référence => quantité]`), `flash`, `admin_id` |
| Format JSON de l'API | `{ "success": true, "data": { "lignes": [...], "total": 120.5, "count": 2 }, "message": "..." }` |

### API `api/panier.php`

| Requête | Action | Effet |
|---|---|---|
| GET | (aucune) | Consulter le panier |
| POST | `add` | Ajouter un produit (quantité limitée au stock) |
| POST | `update` | Changer la quantité (0 = retirer) |
| POST | `remove` | Retirer un produit |
| POST | `clear` | Vider le panier |

---

## 5. Choix et sécurité

- **GET** pour lire (listes, détails, consultation), **POST** pour modifier (inscription, connexion, ajout au panier, commande, validation).
- **Requêtes préparées PDO** partout : pas d'injection SQL.
- **`htmlspecialchars`** à l'affichage : pas de XSS.
- **`password_hash` / `password_verify`** pour les mots de passe.
- **`session_regenerate_id`** à la connexion.
- **`requireClient()`** et **`requireAdmin()`** protègent les pages réservées.
- Le **prix est lu en base** par le serveur, jamais envoyé par le navigateur.
- Le panier est en **session** : un visiteur peut le remplir sans compte, la connexion n'est exigée qu'à la validation.
- La **transaction** garantit « tout ou rien » ; `FOR UPDATE` évite la survente ; le prix est copié dans `ligne_commande` pour garder l'historique.
- Amélioration possible : jeton CSRF dans les formulaires POST.

---

## 6. Tester

1. Inscription : e-mail déjà utilisé → erreur ; nouvel e-mail → redirection vers la connexion.
2. Connexion : mauvais mot de passe → erreur ; bon → « Bonjour … » dans la navbar.
3. Ajouter un produit : toast et compteur en direct, sans recharger.
4. Page panier : changer une quantité, supprimer une ligne, vider.
5. Valider la commande : vérifier dans phpMyAdmin les tables `commande` et `ligne_commande`, et la baisse du stock.
6. Stock insuffisant : mettre un stock à 1, demander 3 → message d'erreur, rien d'enregistré.
7. Admin : filtrer par statut, ouvrir le détail, valider avec une date, vérifier l'e-mail reçu, puis marquer livrée.
8. Accès sans connexion : ouvrir « Mes commandes » ou une page admin → redirection vers la connexion.

## 7. Dépannage

| Problème | Cause probable |
|---|---|
| « Failed opening required config.php » | Créer `config/config.php` à partir de `config.example.php` |
| Page introuvable sur « Commandes » en admin | Le lien du menu doit utiliser `controller=adminCommande` |
| E-mail non envoyé | Vérifier `mail_user`, `mail_pass` (mot de passe d'application) et le dossier `libs/PHPMailer` |
| Le panier ne s'ajoute pas | Le bouton doit avoir la classe `btn-ajouter-panier` et `data-reference` ; `panier.js` doit être chargé (navbar) |