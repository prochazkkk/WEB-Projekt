<?php 
for ($i = 1; $i <= 10; $i++) {
    echo $i . "<br>";
}
?>

<?php
for ($i=2; $i <= 20; $i++) { 
    if ($i %2 == 0) {
        echo $i . "<br>";
    }
}
?>

<?php
$number = 7;
for ($i=1; $i <= 10; $i++) { 
    echo $number . "x" . $i . "=" . ($number * $i) . "<br>";
}
?>

<?php
$sum = 0;
for ($i=1; $i <= 100; $i++) { 
    $sum = $sum + $i;
}
echo $sum . "<br>";
?>

<?php 
$counter = 10;
while ($counter >= 1) {
    echo $counter . "<br>";
    $counter--;
}
echo "hotovo";
?>

<?php 
$number = 8;
while ($number < 5) {
    echo $number . "<br>";
}

do {
    echo $number . "<br>";
} while ($number < 5);
?>

<?php
$i = 1;
while ($i <= 5) {
    echo "$i<br>";
    $i++;
}
?>

<?php
for ($i=1; $i <= 20; $i++) { 
    echo $i . " ";
}

echo "<br>";

$pocet = 0;

for ($i=2; $i <= 20; $i++) { 
    if ($i %2 == 0) {
        echo $i . " ";
        $pocet++;
    }
}

echo "<br>";

$soucet = 0;
for ($i=1; $i <= 20; $i++) {
    $soucet = $i + $soucet;
}
echo $soucet . "<br>";

$max = 5;
while ($max >= 1) {
    echo $max . " ";
    $max --;
}

echo "<br>";

$i = 1;
do {
    echo "pokus " . $i . ", ";
    $i++;
} while ($i <= 3);
?>

