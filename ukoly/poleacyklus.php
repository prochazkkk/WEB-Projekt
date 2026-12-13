<?php
$movies = ["avatar", "titanic", "shrek", "jursky park"];

echo $movies[0] . "<br>";
echo $movies[3] . "<br>";

$movies[] = "ledove kralovstvi";

echo "celkovy pocet filmu je " . count($movies);

echo "<ol>";

foreach ($movies as $movies) {
    echo "<li>" . $movies . "</li>";
}

echo "</ol>";
?>

<?php
$grades = [1, 2, 1, 3, 2, 1, 4];

$sum = 0;
$pocet = 0;

foreach ($grades as $grades) {
    $sum = $grades + $sum;
    $pocet ++;
}

$prumer = $sum / $pocet;

echo round($prumer, 2) . "<br>";
?>

<?php 
$temperatures = [18, 22, 25, 19, 27, 24, 16];

$soucet = 0;
foreach ($temperatures as $temperatures) {
    if ($temperatures >= 23) {
        echo $temperatures . ", ";
        $soucet++;
    }
}
echo "<br>";
echo $soucet;
?>


//Vytvořte asociativní pole $product s klíči "Název", "Kategorie", "Cena" a "Skladem". Pomocí cyklu foreach ($product as $key => $value) vypište všechny parametry produktu do přehledné HTML tabulky (<table>).
<?php

$product = [
    "Název" => "Notebook",
    "Kategorie" => "Elektronika",
    "Cena" => 15000,
    "Skladem" => "Ano"
];

echo "<table border='1'>";

foreach ($product as $key => $value) {
    echo "<tr>";
    echo "<td>" . $key . "</td>";
    echo "<td>" . $value . "</td>";
    echo "</tr>";
}

echo "</table>";
?>

// Vytvořte pole platných slevových kupónů $coupons = ["LETO20", "STUDENT15", "VIP50"]; a proměnnou
// $enteredCoupon = "STUDENT15";. Pomocí funkce in_array() a podmínky if / else vypište, zda byl kupón
// přijat, nebo je neplatný.

<?php

$coupons = ["LETO20", "STUDENT15", "VIP50"];

$enteredCoupon = "STUDENT15";

if (in_array($enteredCoupon, $coupons)) {
    echo "Kupón byl přijat.";
} else {
    echo "Kupón je neplatný.";
}
?>

// Následující skript obsahuje tři časté začátečnické chyby. Vysvětlete, proč kód nefunguje správně, a
// upravte jej tak, aby vypsal všechny body a správný poslední prvek.
// KÓD K OPRAVĚ

<?php

$points = [12, 18, 25, 30];

foreach ($points as $point) {
    echo "Body: $point<br>";
}

echo "Poslední prvek: " . $points[count($points) - 1];

?>


// Vytvořte jeden samostatný PHP soubor, který zpracuje data o cenách zboží a dodavateli. Nepoužívejte
// formuláře ani vlastní funkce. Jednotlivé části přehledně oddělte HTML nadpisy (<h2>).
//
// Část A – Seznam položek
// Vytvořte indexované pole $items s 5 názvy produktů (např. Klávesnice,
// Myš, Monitor, Sluchátka, Webkamera) a vypište je do odrážkového
// seznamu <ul> pomocí foreach.
//
// Část B – Statistika cen
// Vytvořte pole cen $prices = [890, 450, 4200, 1150, 990];. Pomocí foreach
// spočítejte celkovou hodnotu všech položek a vypište také průměrnou cenu
// (zaokrouhlenou na 2 desetinná místa).
//
// Část C – Dražší zboží
// Pomocí foreach a podmínky if vypište pouze ty ceny z pole $prices, které
// jsou vyšší než 1 000 Kč, a spočítejte, kolik takových položek v poli je.
//
// Část D – Karta dodavatele
// Vytvořte asociativní pole $supplier s klíči "Firma", "Město", "IČO" a
// "Doprava zdarma". Pomocí foreach ($supplier as $key => $value) jej
// vypište jako tabulku <table>.
//
// Část E – Kontrola položky
// Pomocí funkce in_array() ověřte, zda se v poli $items nachází položka
// "Monitor", a vypište výsledek kontroly.
<?php

// A – Seznam položek

echo "<h2>A – Seznam položek</h2>";

$items = ["Klávesnice", "Myš", "Monitor", "Sluchátka", "Webkamera"];

echo "<ul>";

foreach ($items as $item) {
    echo "<li>" . $item . "</li>";
}

echo "</ul>";


// B – Statistika cen

echo "<h2>B – Statistika cen</h2>";

$prices = [890, 450, 4200, 1150, 990];

$sum = 0;

foreach ($prices as $price) {
    $sum += $price;
}

$average = $sum / count($prices);

echo "Celková cena: " . $sum . " Kč<br>";
echo "Průměrná cena: " . round($average, 2) . " Kč<br>";


// C – Dražší zboží

echo "<h2>C – Dražší zboží</h2>";

$count = 0;

foreach ($prices as $price) {
    if ($price > 1000) {
        echo $price . " Kč<br>";
        $count++;
    }
}

echo "Počet dražších položek: " . $count;


// D – Karta dodavatele

echo "<h2>D – Karta dodavatele</h2>";

$supplier = [
    "Firma" => "Alza",
    "Město" => "Praha",
    "IČO" => "12345678",
    "Doprava zdarma" => "Ano"
];

echo "<table border='1'>";

foreach ($supplier as $key => $value) {
    echo "<tr>";
    echo "<td>" . $key . "</td>";
    echo "<td>" . $value . "</td>";
    echo "</tr>";
}

echo "</table>";


// E – Kontrola položky

echo "<h2>E – Kontrola položky</h2>";

if (in_array("Monitor", $items)) {
    echo "Monitor se nachází v seznamu.";
} else {
    echo "Monitor se v seznamu nenachází.";
}

?>