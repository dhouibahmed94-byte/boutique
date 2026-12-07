<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="accueil-bandeau">
    <h1>Boutique de vêtements</h1>
    <p>Des pièces simples et de qualité, payables à la livraison.</p>
    <a href="<?= BASE_URL ?>/product" class="bouton-commande">Voir le catalogue</a>
</section>

<h2>Catégories</h2>
<div class="grille-categories">
    <?php foreach ($categories as $cat): ?>
        <a href="<?= BASE_URL ?>/product?categorie=<?= urlencode($cat['slug']) ?>" class="categorie-lien">
            <?= htmlspecialchars($cat['nom']) ?>
        </a>
    <?php endforeach; ?>
</div>

<h2>Nouveautés</h2>
<?php if (empty($nouveautes)): ?>
    <p>Aucun produit pour le moment.</p>
<?php else: ?>
    <div class="grille">
        <?php foreach ($nouveautes as $p): ?>
            <a href="<?= BASE_URL ?>/product/afficher/<?= (int) $p['id'] ?>" class="carte">
                <img src="<?= BASE_URL ?>/images/<?= htmlspecialchars($p['image'] ?? 'placeholder.jpg') ?>"
                     alt="<?= htmlspecialchars($p['nom']) ?>">
                <h2><?= htmlspecialchars($p['nom']) ?></h2>
                <p class="categorie"><?= htmlspecialchars($p['categorie_nom']) ?></p>
                <p class="prix"><?= number_format($p['prix'], 2, ',', ' ') ?> DT</p>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>