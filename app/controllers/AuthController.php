<?php
class AuthController extends Controller
{
    // URL : /boutique/public/auth/inscription
    public function inscription(): void
    {
        $erreurs = [];
        $valeurs = ['nom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''];
        $modele  = $this->model('User');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valeurs['nom']       = trim($_POST['nom'] ?? '');
            $valeurs['email']     = trim($_POST['email'] ?? '');
            $valeurs['telephone'] = trim($_POST['telephone'] ?? '');
            $valeurs['adresse']   = trim($_POST['adresse'] ?? '');
            $motDePasse           = $_POST['mot_de_passe'] ?? '';

            if ($valeurs['nom'] === '')                          $erreurs[] = 'Le nom est obligatoire.';
            if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = 'L\'email n\'est pas valide.';
            if (strlen($motDePasse) < 4)                         $erreurs[] = 'Le mot de passe doit contenir au moins 4 caractères.';
            if ($valeurs['telephone'] === '')                    $erreurs[] = 'Le téléphone est obligatoire (pour la livraison).';
            if ($valeurs['adresse'] === '')                      $erreurs[] = 'L\'adresse est obligatoire (pour la livraison).';

            if (empty($erreurs) && $modele->parEmail($valeurs['email']) !== null) {
                $erreurs[] = 'Un compte existe déjà avec cet email.';
            }

            if (empty($erreurs)) {
                $modele->creer($valeurs['nom'], $valeurs['email'], $motDePasse,
                               $valeurs['telephone'], $valeurs['adresse']);
                $this->redirect('auth/connexion?inscrit=1');
            }
        }

        $this->render('account/inscription', [
            'titre'    => 'Inscription',
            'erreurs'  => $erreurs,
            'valeurs'  => $valeurs,
        ]);
    }

    // URL : /boutique/public/auth/connexion
    public function connexion(): void
    {
        $erreurs = [];
        $email   = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email      = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            $utilisateur = $this->model('User')->parEmail($email);

            if ($utilisateur === null || $utilisateur['mot_de_passe'] !== $motDePasse) {
                $erreurs[] = 'Email ou mot de passe incorrect.';
            } else {
                session_regenerate_id(true);
                $_SESSION['utilisateur'] = [
                    'id'   => (int) $utilisateur['id'],
                    'nom'  => $utilisateur['nom'],
                    'role' => $utilisateur['role'],
                ];
                $this->redirect($utilisateur['role'] === 'admin' ? 'admin' : 'product');
            }
        }

        $this->render('account/connexion', [
            'titre'   => 'Connexion',
            'erreurs' => $erreurs,
            'email'   => $email,
            'inscrit' => isset($_GET['inscrit']),
        ]);
    }

    // URL : /boutique/public/auth/deconnexion
    public function deconnexion(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('auth/connexion');
    }
}