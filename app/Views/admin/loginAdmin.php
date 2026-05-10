<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
<body>
    <form method="post" action="/doLoginAdmin">
        <?= csrf_field() ?>

        <div class="field">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="field">
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
        </div>

        <button class="btn" type="submit">Se connecter</button>

    </form>
</body>

</html>