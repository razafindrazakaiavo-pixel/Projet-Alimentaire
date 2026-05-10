<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paramètres</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <style>
        .admin-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #2c3e50; color: white; padding: 25px; }
        .main-content { flex: 1; background: #f8f9fa; padding: 35px; }
        .config-box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 500px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .btn-save { background: #dd4814; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-top: 10px; }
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
            <h1>Paramètres Généraux</h1>
            <div class="config-box">
                <form action="#" method="post">
                    <div class="form-group">
                        <label>Prix de l'Option Gold (Ar)</label>
                        <input type="number" name="gold_price" value="50000">
                    </div>
                    <div class="form-group">
                        <label>Remise Gold (%)</label>
                        <input type="number" name="gold_discount" value="15">
                    </div>
                    <div class="form-group">
                        <label>IMC de Référence (Cible)</label>
                        <input type="number" step="0.1" name="target_imc" value="22.0">
                    </div>
                    <button type="submit" class="btn-save">Enregistrer les modifications</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>