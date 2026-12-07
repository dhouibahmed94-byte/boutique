<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1><?= $id ? 'Modifier le produit' : 'Nouveau produit' ?></h1>

<?php if (!empty($erreurs)): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>/admin/produitEnregistrer" class="formulaire">
    <input type="hidden" name="id" value="<?= (int) $id ?>">

    <label>Catégorie
        <select name="categorie_id" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>"
                    <?= (int) $valeurs['categorie_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Nom
        <input type="text" name="nom" value="<?= htmlspecialchars($valeurs['nom']) ?>" required>
    </label>

    <label>Description
        <textarea name="description"><?= htmlspecialchars($valeurs['description']) ?></textarea>
    </label>

    <label>Prix (DT)
        <input type="text" name="prix" value="<?= htmlspecialchars((string) $valeurs['prix']) ?>" required>
    </label>

    <label>Image principale (nom du fichier dans public/images)
        <input type="text" name="image" value="<?= htmlspecialchars($valeurs['image']) ?>"
               placeholder="ex. hoodie-avant.jpg">
    </label>

    <label class="case">
        <input type="checkbox" name="actif" <?= $valeurs['actif'] ? 'checked' : '' ?>>
        Visible sur le site
    </label>

    <h3>Tailles et stock</h3>
    <?php
    // Lignes existantes, plus 3 lignes vides pour en ajouter
    $lignes = array_merge($tailles, array_fill(0, 3, ['taille' => '', 'quantite' => '']));
    ?>
    <?php foreach ($lignes as $t): ?>
        <div class="ligne-taille">
            <input type="text" name="taille[]" maxlength="10" placeholder="Taille (ex. M)"
                   value="<?= htmlspecialchars((string) $t['taille']) ?>">
            <input type="number" name="quantite[]" min="0" placeholder="Stock"
                   value="<?= htmlspecialchars((string) $t['quantite']) ?>">
        </div>
    <?php endforeach; ?>
    <p class="aide">Pour retirer une taille, videz son nom.</p>

    <button type="submit">Enregistrer</button>
</form>

<p><a href="<?= BASE_URL ?>/admin/produits">← Retour aux produits</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>