<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Porte-monnaie</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <div class="page">
        <div class="shell">
            <div class="wallet-container">
                <h1>Mon Porte-monnaie</h1>
                
                <div class="balance-box">
                    <div class="balance-label">Solde Actuel</div>
                    <div class="balance-value"><?= number_format($user['porte_monnaie'] ?? 0, 0, ',', ' ') ?> Ar</div>
                </div>

                <?php if (session()->getFlashdata('Error')): ?>
                    <div class="alert alert-error"><?= session()->getFlashdata('Error') ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <form action="/recharge-wallet" method="post" class="recharge-form">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="code">Code de recharge</label>
                        <input type="text" name="code" id="code" placeholder="Ex: XXXX-XXXX-XXXX" required>
                    </div>
                    <button type="submit" class="btn-recharge">Recharger maintenant</button>
                </form>

                <p style="margin-top: 25px;">
                    <a href="/Accueil" class="link">Retour à l'accueil</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>