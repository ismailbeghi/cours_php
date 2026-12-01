<?php
$username = "ismail";
$score = 170;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ismail</title>
</head>
<body>
    <?php
if ($score < 100) {
    echo "il faut au moins 100 points pour accéder au niveau bonus";
} else {
    echo "bienvenue au niveau bonus, $username !";
}?>
</body>
</html>
