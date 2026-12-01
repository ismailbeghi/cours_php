<?php
$films = [
    ["titre" => "Joker", "annee" => 2019, "realisateur" => "Todd Phillips"],
    ["titre" => "The Matrix", "annee" => 1999, "realisateur" => "Lana et Lilly Wachowski"],
    ["titre" => "Jurassic World", "annee" => 2015, "realisateur" => "Colin Trevorrow"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <ul>
        <?php foreach ($films as $film): ?>
            <li>
                <?= $film["titre"] ?> (<?= $film["annee"] ?>), <?= $film["realisateur"] ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>