<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1>Connexion</h1>

<?php if ($inscrit): ?>
    <p class="succes">Compte créé. Vous pouvez vous connecter.</p>
<?php endif; ?>

<?php if (!empty($erreurs)): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>/auth/connexion" class="formulaire">
    <label>Email
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
    </label>
    <label>Mot de passe
        <input type="password" name="mot_de_passe" required>
    </label>
    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="<?= BASE_URL ?>/auth/inscription">Créer un compte</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>