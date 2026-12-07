<?php
$movies = ["ledovy kralovstvi", "grinch", "sam doma", "ledovy kralovstvi 2"];
echo "prvni film: " . $movies[0] . "<br>";
echo "posledni film: " . $movies[count($movies) - 1] . "<br>";
$movies[] = "ledovy kralovstvi 3";
echo "celkovy pocet filmu: " . count($movies) . "<br>";
?>

<?php
echo "<ol>";
foreach ($movies as $movie) {
    echo "<li>" . $movie . "</li>";
}
echo "</ol>";
?>

<?php 
$grades = [1, 2, 1, 3, 2, 1, 4];
$sum = 0;

foreach ($grades as $grade) {
    $sum += $grade;
}

$average = round($sum / count($grades), 2);
echo "Aritmetický průměr: " . $average;
?>

<?php
$temperatures = [18, 22, 25, 19, 27, 24, 16];
$hotDays = 0;

foreach ($temperatures as $temperature) {
    if ($temperature >= 23) {
        echo "Teplota: " . $temperature . " °C<br>";
        $hotDays++;
    }
}
echo "Počet dnů s teplotou alespoň 23 °C: " . $hotDays;
?>