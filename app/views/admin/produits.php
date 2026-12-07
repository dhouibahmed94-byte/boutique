<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Produits</h1>

<p><a href="<?= BASE_URL ?>/admin/produitNouveau" class="bouton-commande">Ajouter un produit</a></p>

<table class="panier">
    <thead>
        <tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Affichage</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($produits as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['nom']) ?></td>
                <td><?= htmlspecialchars($p['categorie_nom']) ?></td>
                <td><?= number_format($p['prix'], 2, ',', ' ') ?> DT</td>
                <td><?= $p['actif'] ? 'En vente' : '<span class="rupture-texte">Masqué</span>' ?></td>
                <td class="actions">
                    <a href="<?= BASE_URL ?>/admin/produitModifier/<?= (int) $p['id'] ?>">Modifier</a>
                    <form method="post" action="<?= BASE_URL ?>/admin/produitBasculer/<?= (int) $p['id'] ?>">
                        <button type="submit" class="secondaire">
                            <?= $p['actif'] ? 'Masquer' : 'Afficher' ?>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>