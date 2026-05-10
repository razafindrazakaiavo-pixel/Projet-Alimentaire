<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Activités</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <h2>BACK OFFICE</h2>
            <ul>
                <li><a href="/admin/dashboard" style="color:white; text-decoration:none;">📊 Tableau de bord</a></li>
                <li><a href="/admin/regimes" style="color:white; text-decoration:none;">🥗 Régimes (CRUD)</a></li>
                <li><a href="/admin/activites" style="color:white; text-decoration:none;">🏃 Activités (CRUD)</a></li>
                <li><a href="/admin/codes" style="color:white; text-decoration:none;">🔑 Codes & Wallet</a></li>
                <li><a href="/admin/parametres" style="color:white; text-decoration:none;">⚙️ Paramètres</a></li>
            </ul>
        </aside>
        <main class="main-content">
            <div class="header-action">
                <h1>Gestion des Activités Sportives</h1>
                <a href="/admin/activites/add" class="btn-add">+ Nouvelle Activité</a>
            </div>
            <div class="table-section">
                <table>
                    <thead>
                        <tr>
                            <th>Activité</th>
                            <th>Durée (min)</th>
                            <th>Calories</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($activites as $a): ?>
                        <tr>
                            <td><strong><?= esc($a['nom']) ?></strong></td>
                            <td><?= $a['duree_minute'] ?> min</td>
                            <td><?= $a['calories_brulees'] ?> cal</td>
                            <td>
                                <a href="/admin/activites/edit/<?= $a['id'] ?>" class="edit">Modifier</a>
                                <a href="/admin/activites/delete/<?= $a['id'] ?>" class="delete" onclick="return confirm('Supprimer cette activité ?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
