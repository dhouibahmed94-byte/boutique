<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1><?= $id ? 'Modifier le produit' : 'Nouveau produit' ?></h1>

<?php if (!empty($erreurs)): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>/admin/produitEnregistrer" class="formulaire"
      enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <input type="hidden" name="image_actuelle" value="<?= htmlspecialchars($valeurs['image']) ?>">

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

    <label class="case">
        <input type="checkbox" name="actif" <?= $valeurs['actif'] ? 'checked' : '' ?>>
        Visible sur le site
    </label>

    <h3>Photos</h3>
    <p class="aide">JPG, PNG ou WebP, 2 Mo maximum. La photo « avant » est la photo principale du catalogue.</p>

    <?php
    $libellesFaces = ['avant' => 'Avant', 'arriere' => 'Arrière'];
    ?>
    <div class="photos-grille">
        <?php foreach ($libellesFaces as $code => $libelle): ?>
            <?php
            $fichierActuel = $photos[$code] ?? ($code === 'avant' ? $valeurs['image'] : '');
            ?>
            <div class="photo-champ">
                <?php if ($fichierActuel !== ''): ?>
                    <img src="<?= BASE_URL ?>/images/<?= htmlspecialchars($fichierActuel) ?>" alt="">
                <?php else: ?>
                    <div class="vide">Aucune photo</div>
                <?php endif; ?>
                <strong><?= $libelle ?></strong>
                <input type="file" name="photo_<?= $code ?>" accept="image/jpeg,image/png,image/webp">
            </div>
        <?php endforeach; ?>
    </div>

    <h3>Tailles et stock</h3>
    <?php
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