<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Commande n° <?= (int) $commande['id'] ?></h1>

<p>Passée le <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></p>
<p>Statut : <strong><?= str_replace('_', ' ', htmlspecialchars($commande['statut'])) ?></strong></p>
<p>Livraison à : <?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></p>
<p>Téléphone : <?= htmlspecialchars($commande['telephone']) ?></p>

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
<p>Paiement à la livraison.</p>

<p><a href="<?= BASE_URL ?>/order/historique">← Retour à mes commandes</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>