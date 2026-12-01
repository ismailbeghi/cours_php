<?php
function carre(float $nombre): float {
    return $nombre * $nombre;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 6</title>
</head>
<body>
    <p>Chambre : <?= carre(3) ?>m²</p>
    <p>Salon : <?= carre(5) ?>m²</p>
</body>
</html>