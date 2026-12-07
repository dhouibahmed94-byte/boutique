<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Catalogue</h1>

<nav class="filtres">
    <a href="<?= BASE_URL ?>/product" class="<?= $categorieActive === null ? 'actif' : '' ?>">Tous</a>
    <?php foreach ($categories as $cat): ?>
        <a href="<?= BASE_URL ?>/product?categorie=<?= urlencode($cat['slug']) ?>"
           class="<?= $categorieActive === $cat['slug'] ? 'actif' : '' ?>">
            <?= htmlspecialchars($cat['nom']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<?php if (empty($produits)): ?>
    <p>Aucun produit dans cette catégorie.</p>
<?php else: ?>
    <div class="grille">
        <?php foreach ($produits as $p): ?>
            <a href="<?= BASE_URL ?>/product/afficher/<?= (int) $p['id'] ?>" class="carte">
                <div class="retournement">
                    <div class="retournement-inner">
                        <div class="face face-avant">
                            <img src="<?= BASE_URL ?>/images/<?= htmlspecialchars($p['faces']['avant']) ?>"
                                 alt="<?= htmlspecialchars($p['nom']) ?>">
                        </div>
                        <div class="face face-arriere">
                            <img src="<?= BASE_URL ?>/images/<?= htmlspecialchars($p['faces']['arriere']) ?>"
                                 alt="" aria-hidden="true">
                        </div>
                    </div>
                </div>
                <h2><?= htmlspecialchars($p['nom']) ?></h2>
                <p class="categorie"><?= htmlspecialchars($p['categorie_nom']) ?></p>
                <p class="prix"><?= number_format($p['prix'], 2, ',', ' ') ?> DT</p>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>