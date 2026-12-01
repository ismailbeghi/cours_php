<?php
function carre(float $lenght, float $width): float {
    return $lenght * $width;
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
    <p>Chambre : <?= carre(3, 3) ?>m²</p>
    <p>Salon : <?= carre(5, 4) ?>m²</p>
</body>
</html>