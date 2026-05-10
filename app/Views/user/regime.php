<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <style>
        .regime-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px; }
        .regime-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: 1px solid #eee; }
        .regime-card h3 { color: #dd4814; margin-bottom: 10px; }
        .composition { background: #f9f9f9; padding: 10px; border-radius: 8px; margin: 15px 0; font-size: 0.9em; }
        .price-tag { font-weight: bold; font-size: 1.2em; color: #2ecc71; }
        .price-old { color: #999; text-decoration: line-through; font-size: 0.8em; margin-right: 5px; }
        .meta { display: flex; justify-content: space-between; margin-top: 15px; color: #666; font-size: 0.85em; }
        .sports-box { margin-top: 15px; border-top: 1px dashed #ddd; padding-top: 10px; }
        .sports-box h4 { margin: 0 0 5px 0; font-size: 0.95em; color: #555; }
        .sports-box ul { list-style: none; padding: 0; margin: 0; font-size: 0.85em; color: #666; }
    </style>
</head>
<body>
    <div class="page">
        <div class="shell">
            <section class="hero">
                <div class="topbar">
                    <div class="welcome">
                        <h1>Choisir un programme</h1>
                        <p>Objectif : <strong><?= esc($objectif['nom'] ?? 'Non défini') ?></strong></p>
                        <?php if (isset($poids_ideal)): ?>
                            <p>Cible poids idéal : <strong><?= $poids_ideal ?> kg</strong></p>
                        <?php endif; ?>
                    </div>
                    <a href="/objectif" class="link">Changer d'objectif</a>
                </div>

                <?php if (isset($regimes) && !empty($regimes)): ?>
                    <div class="regime-list">
                        <?php foreach($regimes as $regime): ?>
                            <div class="regime-card">
                                <h3><?= esc($regime['nom']) ?></h3>
                                <p><?= esc($regime['description']) ?></p>
                                
                                <div class="composition">
                                    <strong>Composition :</strong><br>
                                    🥩 Viande : <?= esc($regime['pourcentage_viande']) ?>% | 
                                    🐟 Poisson : <?= esc($regime['pourcentage_poisson']) ?>% | 
                                    🍗 Volaille : <?= esc($regime['pourcentage_volaille']) ?>%
                                </div>

                                <div class="sports-box">
                                    <h4>🏃 Activités sportives</h4>
                                    <ul>
                                        <?php if (!empty($regime['sports'])): ?>
                                            <?php foreach ($regime['sports'] as $sport): ?>
                                                <li><strong><?= esc($sport['nom']) ?></strong> : <?= esc($sport['duree_minute']) ?> min (-<?= esc($sport['calories_brulees']) ?> cal)</li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li>Aucun sport spécifique</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>

                                <div style="margin: 10px 0;">
                                    Variation prévue : <strong><?= esc($regime['variation_poids']) ?> kg</strong>
                                </div>

                                <div class="price-tag">
                                    <?php if ($is_gold): ?>
                                        <span class="price-old"><?= number_format($regime['prix'], 0, ',', ' ') ?> Ar</span>
                                        <?php $prixRemise = $regime['prix'] * 0.85; ?>
                                        <?= number_format($prixRemise, 0, ',', ' ') ?> Ar <small>(Gold -15%)</small>
                                    <?php else: ?>
                                        <?= number_format($regime['prix'], 0, ',', ' ') ?> Ar
                                    <?php endif; ?>
                                </div>

                                <div class="meta">
                                    <span>⏱ Durée : <?= esc($regime['duree_jour']) ?> jours</span>
                                </div>

                                <form action="/souscrire-regime" method="post" style="margin-top: 20px;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="regime_id" value="<?= $regime['id'] ?>">
                                    <button type="submit" class="btn" style="width: 100%;">
                                        Choisir ce programme
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="margin-top: 40px; text-align: center;">
                        Désolé, aucun programme n'est disponible pour cet objectif pour le moment.
                    </p>
                <?php endif; ?>

                <p style="margin-top: 30px; text-align: center;">
                    <a href="/Accueil" class="link">Retour au tableau de bord</a>
                </p>
            </section>
        </div>
    </div>
</body>
</html>