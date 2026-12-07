<?php
class OrderController extends Controller
{
    // URL : /boutique/public/order : formulaire de livraison et validation
    public function index(): void
    {
        if (empty($_SESSION['utilisateur'])) {
            $this->redirect('auth/connexion');
        }

        $utilisateurId = (int) $_SESSION['utilisateur']['id'];
        $panier = $this->model('Cart');
        $lignes = $panier->contenu($utilisateurId);

        if (empty($lignes)) {
            $this->redirect('cart');
        }

        $erreurs = [];
        $adresse = '';
        $telephone = '';

        // Coordonnées pré-remplies depuis le compte
        $utilisateur = $this->model('User')->parId($utilisateurId);
        $adresse   = $utilisateur['adresse'] ?? '';
        $telephone = $utilisateur['telephone'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adresse   = trim($_POST['adresse'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');

            if ($adresse === '')   $erreurs[] = 'L\'adresse de livraison est obligatoire.';
            if ($telephone === '') $erreurs[] = 'Le téléphone est obligatoire.';

            // Dernière vérification du stock, au moment de valider
            foreach ($lignes as $l) {
                if ($l['quantite'] > $panier->stock((int) $l['produit_id'], $l['taille'])) {
                    $erreurs[] = "Stock insuffisant pour {$l['nom']} (taille {$l['taille']}).";
                }
            }

            if (empty($erreurs)) {
                $commandeId = $this->model('Order')->creer($utilisateurId, $adresse, $telephone, $lignes);
                $this->redirect('order/confirmation/' . $commandeId);
            }
        }

        $total = $panier->total($utilisateurId);

        $this->render('order/index', [
            'titre'     => 'Commande',
            'lignes'    => $lignes,
            'total'     => $total,
            'erreurs'   => $erreurs,
            'adresse'   => $adresse,
            'telephone' => $telephone,
        ]);
    }

    // URL : /boutique/public/order/confirmation/5
    public function confirmation(string $id = ''): void
    {
        if (empty($_SESSION['utilisateur'])) {
            $this->redirect('auth/connexion');
        }

        $commande = $this->model('Order')->parId((int) $id, (int) $_SESSION['utilisateur']['id']);

        if ($commande === null) {
            http_response_code(404);
            echo '<h1>Commande introuvable</h1>';
            return;
        }

        $this->render('order/confirmation', [
            'titre'    => 'Commande confirmée',
            'commande' => $commande,
        ]);
    }
        // URL : /boutique/public/order/detail/5 : détail d'une commande du client connecté
    public function detail(string $id = ''): void
    {
        if (empty($_SESSION['utilisateur'])) {
            $this->redirect('auth/connexion');
        }

        $modele   = $this->model('Order');
        $commande = $modele->parId((int) $id, (int) $_SESSION['utilisateur']['id']);

        if ($commande === null) {
            http_response_code(404);
            echo '<h1>Commande introuvable</h1>';
            return;
        }

        $this->render('order/detail', [
            'titre'    => 'Commande n° ' . $commande['id'],
            'commande' => $commande,
            'lignes'   => $modele->lignes((int) $id),
        ]);
    }

    // URL : /boutique/public/order/historique
    public function historique(): void
    {
        if (empty($_SESSION['utilisateur'])) {
            $this->redirect('auth/connexion');
        }

        $this->render('order/historique', [
            'titre'     => 'Mes commandes',
            'commandes' => $this->model('Order')->parUtilisateur((int) $_SESSION['utilisateur']['id']),
        ]);
    }
}