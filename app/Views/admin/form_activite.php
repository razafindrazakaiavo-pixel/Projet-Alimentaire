<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= isset($activite) ? 'Modifier' : 'Ajouter' ?> une Activité</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <div class="form-container">
        <h2><?= isset($activite) ? 'Modifier' : 'Ajouter' ?> une activité</h2>
        <form action="/admin/activites/save" method="post">
            <?= csrf_field() ?>
            <?php if(isset($activite)): ?>
                <input type="hidden" name="id" value="<?= $activite['id'] ?>">
            <?php endif; ?>
            <div class="form-group"><label>Nom</label><input type="text" name="nom" value="<?= $activite['nom'] ?? '' ?>" required></div>
            <div class="form-group"><label>Durée (min)</label><input type="number" name="duree_minute" value="<?= $activite['duree_minute'] ?? '' ?>" required></div>
            <div class="form-group"><label>Calories brûlées</label><input type="number" name="calories_brulees" value="<?= $activite['calories_brulees'] ?? '' ?>" required></div>
            <button type="submit" class="btn-submit">Enregistrer</button>
        </form>
    </div>
</body>
</html>