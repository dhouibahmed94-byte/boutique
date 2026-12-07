<?php require __DIR__ . '/../layouts/header.php'; ?>

<article class="fiche">
    <div class="visionneuse">
        <img src="<?= BASE_URL ?>/images/<?= htmlspecialchars($produit['image'] ?? 'placeholder.jpg') ?>"
             alt="<?= htmlspecialchars($produit['nom']) ?>">
    </div>

    <div class="infos">
        <p class="categorie"><?= htmlspecialchars($produit['categorie_nom']) ?></p>
        <h1><?= htmlspecialchars($produit['nom']) ?></h1>
        <p class="prix"><?= number_format($produit['prix'], 2, ',', ' ') ?> DT</p>
        <p><?= nl2br(htmlspecialchars($produit['description'] ?? '')) ?></p>

        <form id="form-ajout" method="post" action="<?= BASE_URL ?>/cart/ajouter" class="achat">
            <input type="hidden" name="produit_id" value="<?= (int) $produit['id'] ?>">

            <h3>Taille</h3>
            <div class="tailles">
                <?php foreach ($tailles as $t): $dispo = $t['quantite'] > 0; ?>
                    <label class="taille <?= $dispo ? '' : 'rupture' ?>">
                        <input type="radio" name="taille" value="<?= htmlspecialchars($t['taille']) ?>"
                               <?= $dispo ? '' : 'disabled' ?>>
                        <span><?= htmlspecialchars($t['taille']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <h3>Quantité</h3>
            <input type="number" name="quantite" value="1" min="1" max="10">

            <button type="submit">Ajouter au panier</button>
            <p id="message-panier" class="message" role="status"></p>
        </form>

        <p><a href="<?= BASE_URL ?>/product">← Retour au catalogue</a></p>
    </div>
</article>

<?php require __DIR__ . '/../layouts/footer.php'; ?>