<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Inscription</h1>

<?php if (!empty($erreurs)): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>/auth/inscription" class="formulaire">
    <label>Nom
        <input type="text" name="nom" value="<?= htmlspecialchars($valeurs['nom']) ?>" required>
    </label>
    <label>Email
        <input type="email" name="email" value="<?= htmlspecialchars($valeurs['email']) ?>" required>
    </label>
    <label>Mot de passe
        <input type="password" name="mot_de_passe" required>
    </label>
    <label>Téléphone
        <input type="text" name="telephone" value="<?= htmlspecialchars($valeurs['telephone']) ?>" required>
    </label>
    <label>Adresse de livraison
        <textarea name="adresse" required><?= htmlspecialchars($valeurs['adresse']) ?></textarea>
    </label>
    <button type="submit">Créer mon compte</button>
</form>

<p>Déjà inscrit ? <a href="<?= BASE_URL ?>/auth/connexion">Se connecter</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>