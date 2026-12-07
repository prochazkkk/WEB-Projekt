<?php
$movies = ["ledovy kralovstvi", "grinch", "sam doma", "ledovy kralovstvi 2"];
echo "prvni film: " . $movies[0] . "<br>";
echo "posledni film: " . $movies[count($movies) - 1] . "<br>";

$movies[] = "ledovy kralovstvi 3";
echo "celkovy pocet filmu: " . count($movies);

echo "<ol>";
foreach ($movies as $movie) {
    echo "<li>" . $movie . "</li>";
}
echo "</ol>";
?>