<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santé</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <main class="auth">
        <section class="auth-card">
            <h2 class="auth-title">Infos santé</h2>
            <p class="auth-sub">Dernière étape avant d'accéder au tableau de bord.</p>

            <form method="post" action="/save-sante">
                <?= csrf_field() ?>

                <div class="field">
                    <input type="number" name="taille" placeholder="Taille (cm)" required>
                </div>
                <div class="field">
                    <input type="number" name="poids" placeholder="Poids (kg)" required>
                </div>

                <button class="btn" type="submit">Terminer</button>
            </form>
        </section>
    </main>
</body>
</html>