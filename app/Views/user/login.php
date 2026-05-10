<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <main class="auth">
        <section class="auth-card">
            <h2 class="auth-title">NutriPlan</h2>
            <p class="auth-sub">Connectez-vous pour continuer.</p>

            <?php if (session()->getFlashdata('Error')): ?>
                <div class="alert">
                    <?= esc((string) session()->getFlashdata('Error')) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/login">
                <?= csrf_field() ?>

                <div class="field">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="field">
                    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
                </div>

                <button class="btn" type="submit">Se connecter</button>
            </form>

            <a class="link" href="/register">S'inscrire</a>
            <a  class="linkk" href="/viewLoginAdmin">Acces Administrateur</a>
        </section>
    </main>
</body>
</html>