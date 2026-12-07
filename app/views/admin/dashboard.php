<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Tableau de bord</h1>

<div class="cartes-stats">
    <div class="stat"><span>Commandes</span><strong><?= $stats['nb_commandes'] ?></strong></div>
    <div class="stat"><span>En attente</span><strong><?= $stats['en_attente'] ?></strong></div>
    <div class="stat"><span>Clients</span><strong><?= $stats['nb_clients'] ?></strong></div>
    <div class="stat"><span>Chiffre d'affaires</span><strong><?= number_format($stats['chiffre'], 2, ',', ' ') ?> DT</strong></div>
</div>

<p>
    <a href="<?= BASE_URL ?>/admin/produits" class="bouton-commande">Gérer les produits</a>
    <a href="<?= BASE_URL ?>/admin/commandes" class="bouton-commande">Gérer les commandes</a>
    <a href="<?= BASE_URL ?>/admin/commandes?statut=en_attente" class="bouton-commande">Commandes en attente</a>
</p>

<h2>Stock faible (3 pièces ou moins)</h2>
<?php if (empty($stats['stock_faible'])): ?>
    <p>Aucune taille en stock faible.</p>
<?php else: ?>
    <table class="panier">
        <thead><tr><th>Produit</th><th>Taille</th><th>Quantité</th></tr></thead>
        <tbody>
            <?php foreach ($stats['stock_faible'] as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['nom']) ?></td>
                    <td><?= htmlspecialchars($s['taille']) ?></td>
                    <td class="<?= $s['quantite'] == 0 ? 'rupture-texte' : '' ?>"><?= (int) $s['quantite'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>