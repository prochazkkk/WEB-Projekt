<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
$sum = 0;

foreach ($points as $point) {
    $sum += $point;
}

$prumer = round($sum / count($points), 2);

$prospel = 0;
$neprospel = 0;
foreach ($points as $point) {
    if ($point >= 15) {
        $prospel++;
    }
    else {
        $neprospel++;
    }
}

$vyborni = 0;
$max = 0;

foreach ($points as $point) {
    if ($point >= 25) {
        $vyborni++;
    }

    if ($point > $max) {
        $max = $point;
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ukoly</title>
</head>
<body>

    <li><h2>Základní údaje</h2></li>

    <li>První výsledek: <?php echo $points[0]; ?></li>
    <li>Poslední výsledek: <?php echo $points[count($points) - 1]; ?></li>
    <li>Celkový počet studentů: <?php echo count($points); ?></li>

    <li><h2>Seznam výsledků</h2></li>

    <ol>
        <?php
        foreach ($points as $point) {
            echo "<li>" . $point . " bodů</li>";
        }
        ?>
    </ol>

    <li><h2>Součet a průměr</h2></li>

    <li>Součet bodů: <?php echo $sum; ?></li>
    <li>Průměrný počet bodů: <?php echo $prumer; ?></li>

    <li><h2>Úspěšnost žáků</h2></li>

    <li>Počet studentů, kteří prospěli: <?php echo $prospel; ?></li>
    <li>Počet studentů, kteří neprospěli: <?php echo $neprospel; ?></li>

    <li><h2>Výborní a maximum</h2></li>

    <li>Počet studentů s výborným výsledkem: <?php echo $vyborni; ?></li>
    <li>Nejvyšší počet bodů: <?php echo $max; ?></li>
</body>
</html>
