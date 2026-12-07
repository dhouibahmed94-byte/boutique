<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'Boutique') ?> | Boutique</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body data-base="<?= BASE_URL ?>" data-connecte="<?= isset($_SESSION['utilisateur']) ? '1' : '0' ?>">
<header class="entete">
    <a href="<?= BASE_URL ?>/" class="logo">Boutique</a>
    <nav>
        <a href="<?= BASE_URL ?>/">Accueil</a>
        <a href="<?= BASE_URL ?>/product">Catalogue</a>
                <?php if (($_SESSION['utilisateur']['role'] ?? '') === 'admin'): ?>
                <a href="<?= BASE_URL ?>/admin">Admin</a>
            <?php endif; ?>
        <a href="<?= BASE_URL ?>/cart">Panier (<span id="compteur-panier">0</span>)</a>
                <?php if (isset($_SESSION['utilisateur']) && $_SESSION['utilisateur']['role'] === 'client'): ?>
            <a href="<?= BASE_URL ?>/order/historique">Mes commandes</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['utilisateur'])): ?>
            <a href="<?= BASE_URL ?>/auth/deconnexion">Déconnexion</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/auth/connexion">Connexion</a>
        <?php endif; ?>
    </nav>
</header>
<main class="contenu">