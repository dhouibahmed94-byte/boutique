<?php
class AdminController extends Controller
{
    // Faces photographiées, dans l'ordre d'affichage
    private const FACES = ['avant', 'droite', 'arriere', 'gauche'];

    // Taille maximale d'une photo : 2 Mo
    private const TAILLE_MAX = 2 * 1024 * 1024;

    // Dossier de destination des photos
    private const DOSSIER_IMAGES = __DIR__ . '/../../public/images/';

    // Accès réservé au rôle admin, sinon retour à la connexion
    private function exigerAdmin(): void
    {
        if (empty($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'admin') {
            $this->redirect('auth/connexion');
        }
    }

    // URL : /boutique/public/admin
    public function index(): void
    {
        $this->exigerAdmin();

        $this->render('admin/dashboard', [
            'titre' => 'Tableau de bord',
            'stats' => $this->model('Admin')->statistiques(),
        ]);
    }

    // URL : /boutique/public/admin/commandes
    public function commandes(): void
    {
        $this->exigerAdmin();

        $statut = $_GET['statut'] ?? null;
        if (!in_array($statut, Admin::STATUTS, true)) {
            $statut = null;
        }

        $this->render('admin/commandes', [
            'titre'       => 'Commandes',
            'commandes'   => $this->model('Admin')->commandes($statut),
            'statutActif' => $statut,
            'statuts'     => Admin::STATUTS,
        ]);
    }

    // URL : /boutique/public/admin/commande/5
    public function commande(string $id = ''): void
    {
        $this->exigerAdmin();

        $modele   = $this->model('Admin');
        $commande = $modele->commande((int) $id);

        if ($commande === null) {
            http_response_code(404);
            echo '<h1>Commande introuvable</h1>';
            return;
        }

        $this->render('admin/commande', [
            'titre'    => 'Commande n° ' . $commande['id'],
            'commande' => $commande,
            'lignes'   => $modele->lignesCommande((int) $id),
            'statuts'  => Admin::STATUTS,
        ]);
    }

    // URL : /boutique/public/admin/changerStatut/5 (POST : statut)
    public function changerStatut(string $id = ''): void
    {
        $this->exigerAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/commandes');
        }

        $statut = $_POST['statut'] ?? '';
        if (in_array($statut, Admin::STATUTS, true)) {
            $this->model('Admin')->changerStatut((int) $id, $statut);
        }

        $this->redirect('admin/commande/' . (int) $id);
    }

    // ---------- Produits ----------

    // URL : /boutique/public/admin/produits
    public function produits(): void
    {
        $this->exigerAdmin();

        $this->render('admin/produits', [
            'titre'    => 'Produits',
            'produits' => $this->model('ProduitAdmin')->tous(),
        ]);
    }

    // URL : /boutique/public/admin/produitNouveau
    public function produitNouveau(): void
    {
        $this->exigerAdmin();

        $this->afficherFormulaire(0, [
            'categorie_id' => 0,
            'nom'          => '',
            'description'  => '',
            'prix'         => '',
            'image'        => '',
            'actif'        => true,
        ], [], [], []);
    }

    // URL : /boutique/public/admin/produitModifier/3
    public function produitModifier(string $id = ''): void
    {
        $this->exigerAdmin();

        $modele  = $this->model('ProduitAdmin');
        $produit = $modele->parId((int) $id);

        if ($produit === null) {
            http_response_code(404);
            echo '<h1>Produit introuvable</h1>';
            return;
        }

        $this->afficherFormulaire((int) $id, [
            'categorie_id' => (int) $produit['categorie_id'],
            'nom'          => $produit['nom'],
            'description'  => $produit['description'] ?? '',
            'prix'         => $produit['prix'],
            'image'        => $produit['image'] ?? '',
            'actif'        => (bool) $produit['actif'],
        ], $modele->tailles((int) $id), [], $modele->photos((int) $id));
    }

    // Affiche le formulaire (id = 0 pour un nouveau produit)
    private function afficherFormulaire(int $id, array $valeurs, array $tailles, array $erreurs, array $photos): void
    {
        $this->render('admin/produit_form', [
            'titre'      => $id ? 'Modifier le produit' : 'Nouveau produit',
            'id'         => $id,
            'valeurs'    => $valeurs,
            'tailles'    => $tailles,
            'erreurs'    => $erreurs,
            'photos'     => $photos,
            'categories' => $this->model('Category')->tous(),
        ]);
    }

    // URL : /boutique/public/admin/produitEnregistrer (POST)
    public function produitEnregistrer(): void
    {
        $this->exigerAdmin();
        file_put_contents(__DIR__ . '/../../debug_upload.txt',
        date('H:i:s') . "\nmethode: " . $_SERVER['REQUEST_METHOD']
        . "\nPOST: " . print_r($_POST, true)
        . "\nFILES: " . print_r($_FILES, true)
        . "\npost_max_size: " . ini_get('post_max_size') . "\n\n", FILE_APPEND);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/produits');
        }

        $id = (int) ($_POST['id'] ?? 0);

        $valeurs = [
            'categorie_id' => (int) ($_POST['categorie_id'] ?? 0),
            'nom'          => trim($_POST['nom'] ?? ''),
            'description'  => trim($_POST['description'] ?? ''),
            'prix'         => trim(str_replace(',', '.', $_POST['prix'] ?? '')),
            'image'        => trim($_POST['image_actuelle'] ?? ''),
            'actif'        => isset($_POST['actif']),
        ];

        // Lignes de taille : les lignes vides sont ignorées
        $tailles = [];
        $nomsTailles = $_POST['taille'] ?? [];
        $quantites   = $_POST['quantite'] ?? [];
        foreach ($nomsTailles as $i => $nom) {
            $nom = trim($nom);
            if ($nom === '') {
                continue;
            }
            $tailles[] = [
                'taille'   => $nom,
                'quantite' => max(0, (int) ($quantites[$i] ?? 0)),
            ];
        }

        // Validation des champs
        $erreurs = [];
        $idsCategories = array_column($this->model('Category')->tous(), 'id');

        if ($valeurs['nom'] === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }
        if (!in_array($valeurs['categorie_id'], $idsCategories)) {
            $erreurs[] = 'Choisissez une catégorie.';
        }
        if (!is_numeric($valeurs['prix']) || (float) $valeurs['prix'] <= 0) {
            $erreurs[] = 'Le prix doit être un nombre positif.';
        }
        if (empty($tailles)) {
            $erreurs[] = 'Ajoutez au moins une taille.';
        }

        $nomsMajuscules = [];
        foreach ($tailles as $t) {
            if (mb_strlen($t['taille']) > 10) {
                $erreurs[] = "La taille « {$t['taille']} » est trop longue (10 caractères maximum).";
            }
            $nomsMajuscules[] = mb_strtoupper($t['taille']);
        }
        if (count(array_unique($nomsMajuscules)) !== count($nomsMajuscules)) {
            $erreurs[] = 'Une même taille est indiquée deux fois.';
        }

        // Vérification des photos envoyées
        if (!is_dir(self::DOSSIER_IMAGES) || !is_writable(self::DOSSIER_IMAGES)) {
            $erreurs[] = 'Le dossier public/images est introuvable ou non accessible en écriture.';
        }
        foreach (self::FACES as $face) {
            $erreur = $this->verifierPhoto($face);
            if ($erreur !== null) {
                $erreurs[] = $erreur;
            }
        }

        if (!empty($erreurs)) {
            $photos = $id ? $this->model('ProduitAdmin')->photos($id) : [];
            $this->afficherFormulaire($id, $valeurs, $tailles, $erreurs, $photos);
            return;
        }

        // Déplacement des photos. Si une copie échoue, rien n'est enregistré en base.
        $nouvellesPhotos = [];
        foreach (self::FACES as $face) {
            if ($this->photoEnvoyee($face)) {
                $nom = $this->deplacerPhoto($face);
                if ($nom === null) {
                    $erreurs[] = "Impossible d'enregistrer la photo « $face » sur le serveur.";
                    break;
                }
                $nouvellesPhotos[$face] = $nom;
            }
        }

        if (!empty($erreurs)) {
            $photos = $id ? $this->model('ProduitAdmin')->photos($id) : [];
            $this->afficherFormulaire($id, $valeurs, $tailles, $erreurs, $photos);
            return;
        }

        // La photo « avant » devient la photo principale du produit
        if (isset($nouvellesPhotos['avant'])) {
            $valeurs['image'] = $nouvellesPhotos['avant'];
        }

        $valeurs['prix'] = (float) $valeurs['prix'];

        $modele    = $this->model('ProduitAdmin');
        $idProduit = $modele->enregistrer($id ?: null, $valeurs, $tailles);

        foreach ($nouvellesPhotos as $face => $fichier) {
            $modele->enregistrerPhoto($idProduit, $face, $fichier);
        }

        $this->redirect('admin/produits');
    }

    // URL : /boutique/public/admin/produitBasculer/3 (POST) : afficher ou masquer
    public function produitBasculer(string $id = ''): void
    {
        $this->exigerAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model('ProduitAdmin')->basculerActif((int) $id);
        }

        $this->redirect('admin/produits');
    }

    // ---------- Gestion des photos ----------

    // Une photo a-t-elle été choisie pour cette face ?
    private function photoEnvoyee(string $face): bool
    {
        return isset($_FILES['photo_' . $face])
            && $_FILES['photo_' . $face]['error'] !== UPLOAD_ERR_NO_FILE;
    }

    // Vérifie la photo d'une face. Renvoie null si tout est correct, sinon le message d'erreur.
    private function verifierPhoto(string $face): ?string
    {
        if (!$this->photoEnvoyee($face)) {
            return null;
        }

        $fichier = $_FILES['photo_' . $face];

        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            return "Erreur lors de l'envoi de la photo « $face » (code " . $fichier['error'] . ').';
        }
        if ($fichier['size'] > self::TAILLE_MAX) {
            return "La photo « $face » dépasse 2 Mo.";
        }

        $infos = getimagesize($fichier['tmp_name']);
        if ($infos === false || !in_array($infos[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return "La photo « $face » n'est pas une image JPG, PNG ou WebP.";
        }

        return null;
    }

    // Déplace la photo dans public/images/ avec un nom sûr.
    // Renvoie le nom du fichier, ou null si le déplacement a échoué.
    private function deplacerPhoto(string $face): ?string
    {
        $fichier = $_FILES['photo_' . $face];
        $infos   = getimagesize($fichier['tmp_name']);

        // L'extension vient du type détecté, pas du nom envoyé par le navigateur
        $extension = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG  => 'png',
            IMAGETYPE_WEBP => 'webp',
        ][$infos[2]];

        $base = preg_replace('/[^a-zA-Z0-9-]/', '-', pathinfo($fichier['name'], PATHINFO_FILENAME));
        $nom  = date('YmdHis') . '-' . $face . '-' . trim($base, '-') . '.' . $extension;

        $cible = self::DOSSIER_IMAGES . $nom;

        if (!move_uploaded_file($fichier['tmp_name'], $cible)) {
            return null;
        }

        return $nom;
    }
}