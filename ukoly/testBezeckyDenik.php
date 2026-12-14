<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Běžecký deník – Varianta A</title>

    <h2>zakladni udaje </h2>
    <?php
    $minutes = [25, 50, 19, 65, 40, 20, 75];
    $minutes[] = 35;
    $promena = 5;

    echo "prvni trenink: " . $minutes[0] . "<br>";
    echo "posledni trenink: " . $minutes[7] . "<br>";
    echo "pocet treninku: " . count($minutes) . "<br>";
    ?>

    <h2> tabulka </h2>
    <?php
    echo "<table border='1'>";
    echo "<thead><tr><th>Minuty</th></tr></thead>";
    echo "<tbody>";
    for ($i = 0; $i < 8; $i++) {
        if ($minutes[$i] < 30) {
            echo "<tr><td>" . $minutes[$i] . " " . "KRATKY" . "</td></tr>";
        } 
        if ($minutes[$i] >= 30 && $minutes[$i] < 60) {
            echo "<tr><td>" . $minutes[$i] . " " . "STREDNI" . "</td></tr>";
        }
        if ($minutes[$i] >= 60) {
            echo "<tr style='background-color: #fdecea;'><td>" . $minutes[$i] . " " . "DLUHY" . "</td></tr>";
        }
    }
    echo "</tbody>";
    echo "<tfoot><tr><td colspan='1'> Celkem: " . array_sum($minutes) . " min</td></tr></tfoot>";
    echo "</table>";
    ?>

 <h2> vypis pomoci li </h2>
    <?php
    echo "<ul>";
    $soucet = 0;
    $pocet = 0;
    $max = 0;
    $rozmezi = 0;
    $delitelne5 = 0;
    foreach ($minutes as $minutes) {
        $soucet = $soucet + $minutes;
        $pocet++;
        if ($minutes > $max) {
            $max = $minutes;
        }
        if ($minutes % 5 == 0) {
            $delitelne5++;
        }
        if ($minutes >= 25 && $minutes <= 50) {
            $rozmezi++;
        }
    }
    echo "</ul>";
    echo "celkem: " . $soucet . " min" . "<br>";
    $prumer = $soucet / $pocet;
    echo "prumer: " . round($prumer, 2) . "<br>";
    echo "pocet mezi rozmezim 25 az 50: " . $rozmezi . "<br>";
    echo "nejdelsi trenink: " . $max . "<br>";
    echo "treninky delitelne 5: " . $delitelne5 . "<br>";
    ?>
    <h2> vypis pomoci while </h2>
    <?php
    $i = $pocet;
    while ($i >= 1) {
        $i--;
        echo $minutes[$i] . "|";
    }
    ?>
</html>