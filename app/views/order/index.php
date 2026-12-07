<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Valider la commande</h1>

<?php if (!empty($erreurs)): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<table class="panier">
    <thead>
        <tr><th>Article</th><th>Taille</th><th>Quantité</th><th>Sous-total</th></tr>
    </thead>
    <tbody>
        <?php foreach ($lignes as $l): ?>
            <tr>
                <td><?= htmlspecialchars($l['nom']) ?></td>
                <td><?= htmlspecialchars($l['taille']) ?></td>
                <td><?= (int) $l['quantite'] ?></td>
                <td><?= number_format($l['prix'] * $l['quantite'], 2, ',', ' ') ?> DT</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p class="total">Total à payer : <?= number_format($total, 2, ',', ' ') ?> DT</p>
<p>Mode de paiement : <strong>à la livraison</strong></p>

<form method="post" action="<?= BASE_URL ?>/order" class="formulaire">
    <label>Adresse de livraison
        <textarea name="adresse" required><?= htmlspecialchars($adresse) ?></textarea>
    </label>
    <label>Téléphone
        <input type="text" name="telephone" value="<?= htmlspecialchars($telephone) ?>" required>
    </label>
    <button type="submit">Confirmer la commande</button>
</form>

<p><a href="<?= BASE_URL ?>/cart">← Retour au panier</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>