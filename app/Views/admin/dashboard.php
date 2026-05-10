<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrateur</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .admin-container { display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: #2c3e50; color: white; padding: 25px; }
        .sidebar h2 { color: #dd4814; margin-bottom: 30px; font-size: 1.4em; border-bottom: 1px solid #3e4f5f; padding-bottom: 10px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li { margin: 18px 0; }
        .sidebar a { color: #ecf0f1; text-decoration: none; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
        .sidebar a:hover { color: #dd4814; padding-left: 5px; }
        
        .main-content { flex: 1; background: #f8f9fa; padding: 35px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .stat-card h3 { font-size: 0.8em; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .stat-card .value { font-size: 1.8em; font-weight: bold; color: #2c3e50; }
        .stat-card.money .value { color: #27ae60; }
        
        .charts-section { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-bottom: 40px; }
        .chart-box { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        
        .table-section { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header-action { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-add { background: #dd4814; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #eee; color: #666; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8em; background: #eee; }
        .actions a { margin-right: 15px; text-decoration: none; font-size: 0.9em; }
        .edit { color: #3498db; } .delete { color: #e74c3c; }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <h2>BACK OFFICE</h2>
            <ul>
                <li><a href="/admin/dashboard">📊 Tableau de bord</a></li>
                <li><a href="/admin/regimes">🥗 Régimes (CRUD)</a></li>
                <li><a href="/admin/activites">🏃 Activités (CRUD)</a></li>
                <li><a href="/admin/codes">🔑 Codes & Wallet</a></li>
                <li><a href="/admin/parametres">⚙️ Paramètres</a></li>
                <li><a href="/Accueil">🌐 Retour Front</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h1>Aperçu de l'Activité</h1>
            
            <div class="stats-grid">
                <div class="stat-card"><h3>Utilisateurs</h3><div class="value"><?= $totalUsers ?></div></div>
                <div class="stat-card"><h3>Membres Gold</h3><div class="value"><?= $goldMembers ?></div></div>
                <div class="stat-card"><h3>Régimes Actifs</h3><div class="value"><?= $activeRegimes ?></div></div>
                <div class="stat-card money"><h3>Revenu Total</h3><div class="value"><?= number_format($totalRevenue, 0, ',', ' ') ?> Ar</div></div>
                <div class="stat-card money"><h3>Revenu du Mois</h3><div class="value"><?= number_format($monthlyRevenue, 0, ',', ' ') ?> Ar</div></div>
            </div>

            <div class="charts-section">
                <div class="chart-box">
                    <h3>Flux de Revenus Mensuels</h3>
                    <canvas id="revChart"></canvas>
                </div>
                <div class="chart-box">
                    <h3>Type d'Utilisateurs</h3>
                    <canvas id="userChart"></canvas>
                </div>
            </div>

            <div class="table-section">
                <div class="header-action">
                    <h2>Régimes Récents</h2>
                    <a href="#" class="btn-add">+ Nouveau Régime</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Programme</th>
                            <th>Objectif</th>
                            <th>Prix</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentRegimes as $r): ?>
                        <tr>
                            <td><strong><?= esc($r['nom']) ?></strong></td>
                            <td><span class="badge"><?= $r['variation_poids'] > 0 ? 'Gain' : 'Perte' ?></span></td>
                            <td><?= number_format($r['prix'], 0, ',', ' ') ?> Ar</td>
                            <td class="actions">
                                <a href="#" class="edit">Modifier</a>
                                <a href="#" class="delete">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        // Graphique Revenus
        new Chart(document.getElementById('revChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                datasets: [{ label: 'Revenus (Ar)', data: [400000, 600000, 550000, 900000, 750000, 850000], borderColor: '#dd4814', tension: 0.3 }]
            }
        });

        // Graphique Users
        new Chart(document.getElementById('userChart'), {
            type: 'doughnut',
            data: {
                labels: ['Standard', 'Gold'],
                datasets: [{ 
                    data: [<?= $totalUsers - $goldMembers ?>, <?= $goldMembers ?>],
                    backgroundColor: ['#2c3e50', '#f1c40f']
                }]
            }
        });
    </script>
</body>
</html>