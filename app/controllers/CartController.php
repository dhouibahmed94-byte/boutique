<?php
class CartController extends Controller
{
    // Renvoie l'identifiant de l'utilisateur connecté, ou répond une erreur JSON
    private function utilisateurId(): int
    {
        if (empty($_SESSION['utilisateur'])) {
            http_response_code(401);
            $this->json(['ok' => false, 'message' => 'Connectez-vous pour utiliser le panier.']);
        }
        return (int) $_SESSION['utilisateur']['id'];
    }

    // Renvoie uniquement les réponses à une requête POST
    private function exigerPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            $this->json(['ok' => false, 'message' => 'Méthode non autorisée.']);
        }
    }

    // Réponse commune : compteur et total à jour
    private function bilan(int $utilisateurId, array $extra = []): void
    {
        $modele = $this->model('Cart');
        $this->json(array_merge([
            'ok'     => true,
            'nombre' => $modele->nombre($utilisateurId),
            'total'  => $modele->total($utilisateurId),
        ], $extra));
    }

    // URL : /boutique/public/cart : page du panier
    public function index(): void
    {
        if (empty($_SESSION['utilisateur'])) {
            $this->redirect('auth/connexion');
        }

        $utilisateurId = (int) $_SESSION['utilisateur']['id'];
        $modele = $this->model('Cart');

        $this->render('cart/index', [
            'titre'  => 'Mon panier',
            'lignes' => $modele->contenu($utilisateurId),
            'total'  => $modele->total($utilisateurId),
        ]);
    }

    // URL : /boutique/public/cart/compteur (GET)
    public function compteur(): void
    {
        $this->bilan($this->utilisateurId());
    }

    // URL : /boutique/public/cart/ajouter (POST : produit_id, taille, quantite)
    public function ajouter(): void
    {
        $this->exigerPost();
        $utilisateurId = $this->utilisateurId();

        $produitId = (int) ($_POST['produit_id'] ?? 0);
        $taille    = trim($_POST['taille'] ?? '');
        $quantite  = max(1, (int) ($_POST['quantite'] ?? 1));

        $modele = $this->model('Cart');

        if ($produitId <= 0 || $taille === '') {
            $this->json(['ok' => false, 'message' => 'Choisissez une taille.']);
        }

        // Le stock ne doit pas être dépassé, panier compris
        $stock    = $modele->stock($produitId, $taille);
        $dejaDans = $modele->quantiteDans($utilisateurId, $produitId, $taille);

        if ($stock === 0) {
            $this->json(['ok' => false, 'message' => 'Cette taille est épuisée.']);
        }
        if ($dejaDans + $quantite > $stock) {
            $this->json(['ok' => false, 'message' => "Stock insuffisant (disponible : $stock)."]);
        }

        $modele->ajouter($utilisateurId, $produitId, $taille, $quantite);
        $this->bilan($utilisateurId, ['message' => 'Article ajouté au panier.']);
    }

    // URL : /boutique/public/cart/modifier (POST : id, quantite)
    public function modifier(): void
    {
        $this->exigerPost();
        $utilisateurId = $this->utilisateurId();

        $ligneId  = (int) ($_POST['id'] ?? 0);
        $quantite = (int) ($_POST['quantite'] ?? 0);

        $modele = $this->model('Cart');

        // Quantité 0 ou moins : on supprime la ligne
        if ($quantite <= 0) {
            $modele->supprimer($utilisateurId, $ligneId);
            $this->bilan($utilisateurId);
        }

        $ligne = $modele->ligne($utilisateurId, $ligneId);
        if ($ligne === null) {
            $this->json(['ok' => false, 'message' => 'Article introuvable.']);
        }

        // Vérification du stock avant de changer la quantité
        $stock = $modele->stock((int) $ligne['produit_id'], $ligne['taille']);
        if ($quantite > $stock) {
            $this->json(['ok' => false, 'message' => "Stock insuffisant (disponible : $stock)."]);
        }

        $modele->modifier($utilisateurId, $ligneId, $quantite);
        $this->bilan($utilisateurId);
    }

    // URL : /boutique/public/cart/supprimer (POST : id)
    public function supprimer(): void
    {
        $this->exigerPost();
        $utilisateurId = $this->utilisateurId();

        $this->model('Cart')->supprimer($utilisateurId, (int) ($_POST['id'] ?? 0));
        $this->bilan($utilisateurId);
    }
}