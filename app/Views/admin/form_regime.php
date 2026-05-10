<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= isset($regime) ? 'Modifier' : 'Ajouter' ?> un Régime</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <div class="form-container">
        <h2><?= isset($regime) ? 'Modifier' : 'Ajouter' ?> un programme</h2>
        <form action="/admin/regimes/save" method="post">
            <?= csrf_field() ?>
            <?php if(isset($regime)): ?>
                <input type="hidden" name="id" value="<?= $regime['id'] ?>">
            <?php endif; ?>
            <div class="form-group"><label>Nom</label><input type="text" name="nom" value="<?= $regime['nom'] ?? '' ?>" required></div>
            <div class="form-group"><label>Description</label><textarea name="description"><?= $regime['description'] ?? '' ?></textarea></div>
            <div class="form-group"><label>Prix (Ar)</label><input type="number" name="prix" value="<?= $regime['prix'] ?? '' ?>" required></div>
            <div class="form-group"><label>Durée (jours)</label><input type="number" name="duree_jour" value="<?= $regime['duree_jour'] ?? '' ?>" required></div>
            <div class="form-group"><label>Variation de poids (kg)</label><input type="number" step="0.1" name="variation_poids" value="<?= $regime['variation_poids'] ?? '' ?>" required></div>
            <div class="form-group">
                <label>Composition (%)</label>
                <div class="composition-grid">
                    <div><small>Viande</small><input type="number" name="pourcentage_viande" value="<?= $regime['pourcentage_viande'] ?? '' ?>"></div>
                    <div><small>Poisson</small><input type="number" name="pourcentage_poisson" value="<?= $regime['pourcentage_poisson'] ?? '' ?>"></div>
                    <div><small>Volaille</small><input type="number" name="pourcentage_volaille" value="<?= $regime['pourcentage_volaille'] ?? '' ?>"></div>
                </div>
            </div>
            <button type="submit" class="btn-submit">Enregistrer</button>
        </form>
    </div>
</body>
</html>