<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Régimes</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <style>
        /* Vous pouvez réutiliser les styles du dashboard ici ou les mettre dans un fichier CSS commun */
        .admin-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #2c3e50; color: white; padding: 25px; }
        .main-content { flex: 1; background: #f8f9fa; padding: 35px; }
        .table-section { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header-action { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-add { background: #dd4814; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #eee; }
        .edit { color: #3498db; margin-right: 10px; }
        .delete { color: #e74c3c; }
    </style>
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
                <li style="margin-top:20px;"><a href="/admin/logout" style="color:#e74c3c; text-decoration:none; font-weight:bold;">🚪 Déconnexion</a></li>
            </ul>
        </aside>
        <main class="main-content">
            <div class="header-action">
                <h1>Gestion des Régimes</h1>
                <a href="/admin/regimes/add" class="btn-add">+ Ajouter un régime</a>
            </div>
            <div class="table-section">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Variation (kg)</th>
                            <th>Prix</th>
                            <th>Durée (j)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($regimes as $r): ?>
                        <tr>
                            <td><strong><?= esc($r['nom']) ?></strong></td>
                            <td><?= $r['variation_poids'] ?> kg</td>
                            <td><?= number_format($r['prix'], 0, ',', ' ') ?> Ar</td>
                            <td><?= $r['duree_jour'] ?></td>
                            <td> 
                                <a href="/admin/regimes/edit/<?= $r['id'] ?>" class="edit">Modifier</a>
                                <a href="/admin/regimes/delete/<?= $r['id'] ?>" class="delete" onclick="return confirm('Supprimer ce régime ?')">Supprimer</a>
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