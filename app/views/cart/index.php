<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Mon panier</h1>

<p id="message-panier" class="message" role="status"></p>

<p id="panier-vide" <?= empty($lignes) ? '' : 'hidden' ?>>
    Votre panier est vide. <a href="<?= BASE_URL ?>/product">Voir le catalogue</a>
</p>

<div id="panier-contenu" <?= empty($lignes) ? 'hidden' : '' ?>>
    <table class="panier">
        <thead>
            <tr>
                <th>Article</th>
                <th>Taille</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Sous-total</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="liste-panier">
            <?php foreach ($lignes as $l): ?>
                <tr class="ligne-panier"
                    data-id="<?= (int) $l['id'] ?>"
                    data-prix="<?= $l['prix'] ?>"
                    data-quantite="<?= (int) $l['quantite'] ?>">
                    <td class="article">
                        <img src="<?= BASE_URL ?>/images/<?= htmlspecialchars($l['image'] ?? 'placeholder.jpg') ?>"
                             alt="">
                        <span><?= htmlspecialchars($l['nom']) ?></span>
                    </td>
                    <td><?= htmlspecialchars($l['taille']) ?></td>
                    <td><?= number_format($l['prix'], 2, ',', ' ') ?> DT</td>
                    <td>
                        <input type="number" class="qte-panier" min="0"
                               value="<?= (int) $l['quantite'] ?>">
                    </td>
                    <td class="sous-total"><?= number_format($l['prix'] * $l['quantite'], 2, ',', ' ') ?> DT</td>
                    <td>
                        <button type="button" class="supprimer-ligne">Supprimer</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="total">
        Total : <span id="total-panier"><?= number_format($total, 2, ',', ' ') ?> DT</span>
    </p>
    <p>
        <a href="<?= BASE_URL ?>/order" class="bouton-commande">Passer la commande</a> ·
        <a href="<?= BASE_URL ?>/product">Continuer mes achats</a>
    </p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>