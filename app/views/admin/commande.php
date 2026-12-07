<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Commande n° <?= (int) $commande['id'] ?></h1>

<p>Client : <strong><?= htmlspecialchars($commande['client_nom']) ?></strong>
   (<?= htmlspecialchars($commande['client_email']) ?>)</p>
<p>Téléphone : <?= htmlspecialchars($commande['telephone']) ?></p>
<p>Livraison à : <?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></p>
<p>Date : <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></p>

<table class="panier">
    <thead>
        <tr><th>Article</th><th>Taille</th><th>Quantité</th><th>Prix unitaire</th><th>Sous-total</th></tr>
    </thead>
    <tbody>
        <?php foreach ($lignes as $l): ?>
            <tr>
                <td><?= htmlspecialchars($l['nom']) ?></td>
                <td><?= htmlspecialchars($l['taille']) ?></td>
                <td><?= (int) $l['quantite'] ?></td>
                <td><?= number_format($l['prix_unitaire'], 2, ',', ' ') ?> DT</td>
                <td><?= number_format($l['prix_unitaire'] * $l['quantite'], 2, ',', ' ') ?> DT</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p class="total">Total : <?= number_format($commande['total'], 2, ',', ' ') ?> DT</p>

<form method="post" action="<?= BASE_URL ?>/admin/changerStatut/<?= (int) $commande['id'] ?>" class="formulaire">
    <label>Statut de la commande
        <select name="statut">
            <?php foreach ($statuts as $s): ?>
                <option value="<?= $s ?>" <?= $commande['statut'] === $s ? 'selected' : '' ?>>
                    <?= str_replace('_', ' ', $s) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Mettre à jour</button>
</form>

<p><a href="<?= BASE_URL ?>/admin/commandes">← Retour aux commandes</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>