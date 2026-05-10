<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
   <h1>Choisir votre objectif</h1>
   
   <?php if (isset($objectifs) && !empty($objectifs)): ?>
       <?php foreach($objectifs as $obj): ?>
           <div style="margin-bottom: 10px;">
               <a href="/objectifs/<?= esc($obj['id']) ?>">
                   <?= esc($obj['nom']) ?>
               </a>
           </div>
       <?php endforeach; ?>
   <?php else: ?>
       <p>Aucun objectif disponible pour le moment.</p>
   <?php endif; ?>
</body>
</html>