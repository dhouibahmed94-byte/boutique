<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Mes commandes</h1>

<?php if (empty($commandes)): ?>
    <p>Vous n'avez pas encore passé de commande.</p>
<?php else: ?>
    <table class="panier">
        <thead>
            <tr><th>N°</th><th>Date</th><th>Total</th><th>Statut</th></tr>
        </thead>
        <tbody>
            <?php foreach ($commandes as $c): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/order/detail/<?= (int) $c['id'] ?>">#<?= (int) $c['id'] ?></a></td>
                    <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                    <td><?= number_format($c['total'], 2, ',', ' ') ?> DT</td>
                    <td><?= htmlspecialchars($c['statut']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>