// Zadání
// Vytvořte PHP skript, který zpracuje bodové výsledky žáků z písemného testu
// (maximum je 30 bodů, hranice úspěšnosti je 15 bodů).
//
// Důležitá pravidla:
// - Nepoužívejte vestavěné funkce array_sum() ani max() – součet i maximum vypočítejte pomocí cyklu.
// - Jednotlivé části výstupu přehledně oddělte HTML nadpisy <h2>.
//
// Na začátek skriptu vložte toto vstupní pole:
//

//$points = [18, 24, 12, 30, 27, 9, 21, 15];

// Část A – Základní údaje:
// - Přidejte na konec pole výsledek 9. žáka (24 bodů) pomocí $points[] = 24;.
// - Vypište celkový počet žáků (count()), první výsledek a poslední výsledek pomocí indexů.

// Část B – Seznam výsledků:
// - Pomocí cyklu foreach vypište všechny body do číslovaného HTML seznamu
//   (<ol><li>...</li></ol>), např. „18 bodů“.

// Část C – Součet a průměr:
// - Pomocí cyklu foreach a akumulátoru $sum = 0 spočítejte celkový součet bodů
//   a aritmetický průměr zaokrouhlený na 2 desetinná místa (round()).

// Část D – Úspěšnost žáků:
// - Pomocí cyklu foreach a podmínky if / else spočítejte, kolik žáků test splnilo
//   (>= 15 bodů) a kolik nesplnilo (< 15 bodů). Oba počty vypište.

// Část E – Výborní a maximum:
// - Pomocí cyklu zjistěte:
// - kolik žáků získalo alespoň 25 bodů,
// - nejvyšší dosažený počet bodů ($max).
<?php

// Pole s výsledky studentů
$points = [18, 24, 12, 30, 27, 9, 21, 15];

// Přidání devátého výsledku
$points[] = 24;


// ČÁST A – Základní údaje

echo "<h2>A – Základní údaje</h2>";

echo "Počet výsledků: " . count($points) . "<br>";
echo "První výsledek: " . $points[0] . "<br>";
echo "Poslední výsledek: " . $points[count($points) - 1] . "<br>";


// ČÁST B – Seznam výsledků

echo "<h2>B – Seznam výsledků</h2>";

echo "<ol>";

foreach ($points as $point) {
    echo "<li>" . $point . " bodů</li>";
}

echo "</ol>";


// ČÁST C – Součet a průměr

echo "<h2>C – Součet a průměr</h2>";

$sum = 0;

foreach ($points as $point) {
    $sum = $sum + $point;
}

$average = $sum / count($points);

echo "Součet bodů: " . $sum . "<br>";
echo "Průměr: " . round($average, 2) . "<br>";


// ČÁST D – Úspěšní a neúspěšní studenti

echo "<h2>D – Úspěšní a neúspěšní studenti</h2>";

$passed = 0;
$failed = 0;

foreach ($points as $point) {

    if ($point >= 15) {
        $passed++;
    } else {
        $failed++;
    }

}

echo "Úspěšní studenti: " . $passed . "<br>";
echo "Neúspěšní studenti: " . $failed . "<br>";


// ČÁST E – Výborné výsledky a maximum

echo "<h2>E – Výborné výsledky a maximum</h2>";

$excellent = 0;
$max = 0;

foreach ($points as $point) {

    if ($point >= 25) {
        $excellent++;
    }

    if ($point > $max) {
        $max = $point;
    }

}

echo "Počet výborných výsledků: " . $excellent . "<br>";
echo "Nejvyšší počet bodů: " . $max . "<br>";

?>