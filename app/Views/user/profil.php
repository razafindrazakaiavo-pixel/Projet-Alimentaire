<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
</head>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
<body>
    <div class="page">
        <div class="shell">
            <section class="hero">
                <div class=" topbar">
                    <div class="welcome">
                        <h1>Completion du profil</h1>
                    </div>
                    <div class=" kpis">
                        <div class="kpi">
                            <h2>Information personnelle</h2>
                            <p class="label">Nom:</p>
                            <p class="value"><?= esc($user['nom'] ?? '') ?></p>
                        </div>

                        <div class="kpi">
                            <p class="label">Email:</p>
                            <p class="value"><?= esc($user['email'] ?? '') ?></p>
                        </div>
                        <div class="kpi">
                            <p class="label">Genre:</p>
                            <p class="value"><?= esc($user['genre'] ?? '') ?></p>
                        </div>

                    </div>
                </div>
            </section>

            <section class="update-account" style="margin-top: 20px; padding: 20px; border-top: 1px solid #ccc;">
                <h2>Mise à jour des informations du compte</h2>
                
                <?php if (session()->getFlashdata('success')): ?>
                    <div style="color: green; margin-bottom: 10px;"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div style="color: red; margin-bottom: 10px;"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <form action="/update-account" method="post">
                    <?= csrf_field() ?>
                    <div class="field" style="margin-bottom: 10px;">
                        <label>Nom complet :</label>
                        <input type="text" name="nom" value="<?= esc($user['nom'] ?? '') ?>" required>
                    </div>
                    <div class="field" style="margin-bottom: 10px;">
                        <label>Email :</label>
                        <input type="email" name="email" value="<?= esc($user['email'] ?? '') ?>" required>
                    </div>
                    <div class="field" style="margin-bottom: 10px;">
                        <label>Nouveau mot de passe (laisser vide pour ne pas changer) :</label>
                        <input type="password" name="mot_de_passe" placeholder="Nouveau mot de passe">
                    </div>
                    <button type="submit" class="btn">Mettre à jour mon compte</button>
                </form>
            </section>

            <section class="update-health" style="margin-top: 20px; padding: 20px; border-top: 1px solid #ccc;">
                <h2>Mise à jour des données de santé</h2>
                
                <?php if (session()->getFlashdata('success')): ?>
                    <div style="color: green; margin-bottom: 10px;"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div style="color: red; margin-bottom: 10px;"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <div class="current-status" style="margin-bottom: 15px;">
                    <p>Votre IMC actuel : <strong><?= $imc ?? '--' ?></strong></p>
                </div>

                <form action="/update-profil" method="post">
                    <?= csrf_field() ?>
                    <div class="field" style="margin-bottom: 10px;">
                        <label>Poids (kg) :</label>
                        <input type="number" step="0.1" name="poids" value="<?= esc($sante['poids'] ?? '') ?>" required>
                    </div>
                    <div class="field" style="margin-bottom: 10px;">
                        <label>Taille (cm) :</label>
                        <input type="number" step="0.1" name="taille" value="<?= esc($sante['taille'] ?? '') ?>" required>
                    </div>
                    <button type="submit" class="btn">Mettre à jour mon IMC</button>
                </form>
            </section>

            <p style="margin-top: 20px;">
                <a href="/Accueil">Retour à l'accueil</a>
            </p>
        </div>
    </div>
</body>

</html>