<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <main class="auth">
        <section class="auth-card">
            <h2 class="auth-title">Créer un compte</h2>
            <p class="auth-sub">Renseignez vos informations.</p>

            <form method="post" action="/save-user">
                <?= csrf_field() ?>

                <div class="field"><input type="text" name="nom" placeholder="Nom" required></div>
                <div class="field"><input type="text" name="prenom" placeholder="Prenom"></div>
                <div class="field"><input type="email" name="email" placeholder="Email" required></div>
                <div class="field"><input type="password" name="mot_de_passe" placeholder="Mot de passe" required></div>
                <div class="field"><input type="date" id="date_naissance" name="date_naissance" required></div>
                <div class="field">
                    <select name="genre" required>
                        <option value="Homme">Homme</option>
                        <option value="Femme">Femme</option>
                    </select>
                </div>

                <button class="btn" type="submit">Suivant</button>
            </form>

            <a class="link" href="/">Déjà un compte ? Se connecter</a>
        </section>
    </main>
</body>
</html>