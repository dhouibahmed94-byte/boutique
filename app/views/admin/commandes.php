<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Commandes</h1>

<nav class="filtres">
    <a href="<?= BASE_URL ?>/admin/commandes" class="<?= $statutActif === null ? 'actif' : '' ?>">Toutes</a>
    <?php foreach ($statuts as $s): ?>
        <a href="<?= BASE_URL ?>/admin/commandes?statut=<?= $s ?>"
           class="<?= $statutActif === $s ? 'actif' : '' ?>"><?= str_replace('_', ' ', $s) ?></a>
    <?php endforeach; ?>
</nav>

<?php if (empty($commandes)): ?>
    <p>Aucune commande.</p>
<?php else: ?>
    <table class="panier">
        <thead>
            <tr><th>N°</th><th>Date</th><th>Client</th><th>Téléphone</th><th>Total</th><th>Statut</th></tr>
        </thead>
        <tbody>
            <?php foreach ($commandes as $c): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/admin/commande/<?= (int) $c['id'] ?>">#<?= (int) $c['id'] ?></a></td>
                    <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                    <td><?= htmlspecialchars($c['client_nom']) ?></td>
                    <td><?= htmlspecialchars($c['telephone']) ?></td>
                    <td><?= number_format($c['total'], 2, ',', ' ') ?> DT</td>
                    <td><?= str_replace('_', ' ', htmlspecialchars($c['statut'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>