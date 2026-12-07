<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Merci pour votre commande !</h1>

<p class="succes">
    Commande n° <?= (int) $commande['id'] ?> enregistrée le
    <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?>.
</p>

<p>Total : <strong><?= number_format($commande['total'], 2, ',', ' ') ?> DT</strong></p>
<p>Livraison à : <?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></p>
<p>Téléphone : <?= htmlspecialchars($commande['telephone']) ?></p>
<p>Vous paierez à la réception de votre colis.</p>

<p>
    <a href="<?= BASE_URL ?>/order/historique">Voir mes commandes</a> ·
    <a href="<?= BASE_URL ?>/product">Continuer mes achats</a>
</p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>