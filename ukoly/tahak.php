<?php

/*
============================================================
                  PHP – TAHÁK K TESTU
============================================================

OBSAH:
1. Proměnné
2. Pole (array)
3. Indexy v poli
4. Přidávání hodnot do pole
5. Funkce count()
6. Výpis pomocí echo
7. Spojování textu a proměnných
8. Cyklus foreach
9. Cyklus for
10. Podmínka if / else
11. Porovnávací operátory
12. Počítání pomocí proměnné
13. Sčítání hodnot v poli
14. Výpočet průměru
15. Hledání nejvyšší hodnoty bez max()
16. Počítání hodnot podle podmínky
17. Funkce round()
18. HTML v PHP
19. Komentáře
20. Nejčastější chyby
21. Celý vzorový příklad


============================================================
1. PROMĚNNÉ
============================================================

Proměnná slouží k uložení nějaké hodnoty.

V PHP se každá proměnná píše se znakem $.

Příklady:

$jmeno = "Petr";
$vek = 17;
$body = 25;
$prumer = 18.5;

Text se píše do uvozovek.
Čísla se píší bez uvozovek.

Znak = znamená PŘIŘAZENÍ hodnoty do proměnné.

Například:

$body = 25;

Do proměnné $body uložíme číslo 25.


DŮLEŽITÉ:
Proměnnou musíme před použitím vytvořit.

Například:

$soucet = 0;

Tím vytvoříme proměnnou a nastavíme její počáteční hodnotu na 0.


============================================================
2. POLE – ARRAY
============================================================

Pole slouží k uložení více hodnot do jedné proměnné.

Vytvoření pole:

$body = [18, 24, 12, 30, 27, 9, 21, 15];

V poli máme uložených 8 čísel.

Každá hodnota má svoje pořadí, kterému říkáme INDEX.

DŮLEŽITÉ:
Indexování v PHP začíná od NULY, nikoliv od jedničky.

Příklad:

$body = [18, 24, 12, 30];

Index:       0   1   2   3
Hodnota:    18  24  12  30

První hodnota má index 0.
Druhá hodnota má index 1.
Třetí hodnota má index 2.
Čtvrtá hodnota má index 3.

Jak získat konkrétní hodnotu?

echo $body[0];

Vypíše 18.

echo $body[2];

Vypíše 12.

POZOR:
Když napíšeme $body[4], ale pole má pouze 4 hodnoty,
snažíme se získat hodnotu, která neexistuje.


============================================================
3. PŘIDÁVÁNÍ HODNOT DO POLE
============================================================

Novou hodnotu můžeme přidat na konec pole pomocí [].

Příklad:

$body = [18, 24, 12];

$body[] = 30;

Výsledné pole:

[18, 24, 12, 30]

PHP automaticky přidá hodnotu na konec pole.

Můžeme přidávat i více hodnot:

$body[] = 15;
$body[] = 20;
$body[] = 28;


============================================================
4. FUNKCE count()
============================================================

Funkce count() zjistí, kolik hodnot je v poli.

Příklad:

$body = [18, 24, 12, 30];

echo count($body);

Výsledek: 4

V poli jsou celkem 4 hodnoty.

POZOR:
count() počítá počet prvků, ne jejich součet!

Příklad:

$body = [10, 20, 30];

count($body) = 3

Součet hodnot je 60, ale počet hodnot je 3.


JAK ZJISTIT POSLEDNÍ HODNOTU V POLI?

Použijeme:

$body[count($body) - 1]

Proč?

count($body) vrátí počet hodnot.

Pokud máme 4 hodnoty, count() vrátí 4.

Ale indexy začínají od nuly:

0, 1, 2, 3

Proto musíme odečíst 1.

Příklad:

$body = [10, 20, 30, 40];

echo $body[count($body) - 1];

Výsledek: 40


============================================================
5. VÝPIS POMOCÍ echo
============================================================

echo slouží k vypsání textu nebo hodnoty na stránku.

Příklad:

echo "Ahoj";

Výsledek:
Ahoj

Výpis proměnné:

$vek = 17;

echo $vek;

Výsledek:
17

Můžeme vypsat i text a proměnnou společně:

$jmeno = "Petr";

echo "Jmenuji se " . $jmeno;

Výsledek:
Jmenuji se Petr


============================================================
6. SPOJOVÁNÍ TEXTU A PROMĚNNÝCH
============================================================

V PHP používáme tečku . pro spojování textu
a proměnných.

Příklad:

$body = 25;

echo "Počet bodů: " . $body;

Výsledek:
Počet bodů: 25

Tečka spojuje jednotlivé části výpisu.

Můžeme spojit více věcí:

echo "Student získal " . $body . " bodů.";

DŮLEŽITÉ:
Tečka . znamená spojování.
Znaménko + znamená matematické sčítání.


============================================================
7. CYKLUS foreach
============================================================

foreach slouží k procházení všech hodnot v poli.

Je to jeden z nejdůležitějších cyklů pro práci s poli.

Základní zápis:

foreach ($pole as $hodnota) {

    // příkazy

}

Vysvětlení:

foreach = procházej postupně všechny hodnoty v poli

$pole = pole, které chceme procházet

as = jako

$hodnota = proměnná, do které se postupně ukládají
jednotlivé hodnoty z pole

Příklad:

$body = [18, 24, 12, 30];

foreach ($body as $bod) {

    echo $bod . "<br>";

}

Co se děje?

1. Do proměnné $bod se uloží 18.
2. Provede se příkaz echo.
3. Do proměnné $bod se uloží 24.
4. Provede se příkaz echo.
5. Do proměnné $bod se uloží 12.
6. Provede se příkaz echo.
7. Do proměnné $bod se uloží 30.
8. Provede se příkaz echo.

Výsledek:

18
24
12
30

Cyklus skončí, když projde všechny hodnoty v poli.


CO ZNAMENÁ AS?

as znamená přibližně "jako".

Například:

foreach ($body as $bod)

Čti si to takto:

Pro každou hodnotu v poli $body ji ulož jako $bod.


DŮLEŽITÉ:
Název proměnné za as si můžeme zvolit sami.

Například:

foreach ($body as $cislo)

foreach ($body as $hodnota)

foreach ($body as $x)

Všechny tři zápisy mohou fungovat stejně.

Je ale dobré zvolit název, který popisuje hodnotu.


============================================================
8. CYKLUS foreach – SPOJENÍ S HTML
============================================================

Pomocí foreach můžeme vytvořit například očíslovaný seznam.

Příklad:

$body = [18, 24, 12, 30];

echo "<ol>";

foreach ($body as $bod) {

    echo "<li>" . $bod . " bodů</li>";

}

echo "</ol>";

Vysvětlení HTML značek:

<ol> = očíslovaný seznam

<li> = jedna položka seznamu

</ol> = konec očíslovaného seznamu

Výsledek na stránce bude seznam:

1. 18 bodů
2. 24 bodů
3. 12 bodů
4. 30 bodů


============================================================
9. CYKLUS for
============================================================

Cyklus for používáme, když chceme opakovat příkazy
určitý početkrát.

Základní zápis:

for (začátek; podmínka; změna) {

    // příkazy

}

Příklad:

for ($i = 1; $i <= 5; $i++) {

    echo $i . "<br>";

}

Vysvětlení:

$i = 1
Nastavíme počáteční hodnotu na 1.

$i <= 5
Cyklus poběží, dokud je i menší nebo rovno 5.

$i++
Po každém opakování zvýšíme i o 1.

Výsledek:

1
2
3
4
5


CO ZNAMENÁ $i++ ?

$i++ znamená přičti k proměnné 1.

Příklad:

$i = 5;
$i++;

Výsledek: 6


CO ZNAMENÁ $i-- ?

$i-- znamená odečti od proměnné 1.

Příklad:

$i = 5;
$i--;

Výsledek: 4


CO ZNAMENÁ += ?

$i += 2;

Je to stejné jako:

$i = $i + 2;

Přičte 2 k aktuální hodnotě.


ROZDÍL MEZI for A foreach:

for:
Používáme například při opakování určitého počtu kroků.

foreach:
Používáme hlavně při procházení všech hodnot v poli.


============================================================
10. PODMÍNKA if / else
============================================================

Podmínka slouží k rozhodování.

Pokud je podmínka pravdivá, provede se první část.
Pokud pravdivá není, provede se část else.

Základní zápis:

if (podmínka) {

    // provede se, pokud je podmínka pravdivá

} else {

    // provede se, pokud podmínka pravdivá není

}


PŘÍKLAD:

$body = 20;

if ($body >= 15) {

    echo "Student uspěl.";

} else {

    echo "Student neuspěl.";

}

Vysvětlení:

Pokud má student alespoň 15 bodů,
vypíše se, že uspěl.

Pokud má méně než 15 bodů,
vypíše se, že neuspěl.


MŮŽEME POUŽÍT I elseif:

if ($body >= 25) {

    echo "Výborný výsledek.";

} elseif ($body >= 15) {

    echo "Student uspěl.";

} else {

    echo "Student neuspěl.";

}

elseif znamená další podmínku,
která se kontroluje, pokud předchozí podmínka neplatila.


============================================================
11. POROVNÁVACÍ OPERÁTORY
============================================================

Tyto operátory budeme používat v podmínkách if.

==  znamená rovná se
!=  znamená nerovná se
>   znamená větší než
<   znamená menší než
>=  znamená větší nebo rovno
<=  znamená menší nebo rovno

PŘÍKLADY:

$body == 15
Je počet bodů přesně 15?

$body != 15
Je počet bodů jiný než 15?

$body > 15
Je počet bodů větší než 15?

$body < 15
Je počet bodů menší než 15?

$body >= 15
Je počet bodů alespoň 15?

$body <= 15
Je počet bodů maximálně 15?


VELMI DŮLEŽITÉ:

=  znamená PŘIŘAZENÍ

== znamená POROVNÁNÍ

Příklad:

$body = 15;

Tím uložíme do proměnné 15.

if ($body == 15)

Tím kontrolujeme, jestli je hodnota 15.


============================================================
12. POČÍTÁNÍ POMOCÍ PROMĚNNÉ
============================================================

Když chceme zjistit, kolik hodnot splňuje nějakou podmínku,
vytvoříme si počítadlo.

Například chceme zjistit počet úspěšných studentů.

Nejdříve nastavíme počítadlo na nulu:

$pocet = 0;

Potom projdeme pole:

foreach ($body as $bod) {

    if ($bod >= 15) {

        $pocet++;

    }

}

echo $pocet;

Vysvětlení:

$pocet = 0;

Na začátku nemáme započítaného žádného studenta.

if ($bod >= 15)

Kontrolujeme, jestli má student alespoň 15 bodů.

$pocet++;

Pokud podmínka platí, zvýšíme počítadlo o 1.

Na konci vypíšeme počet úspěšných studentů.


POČÍTÁNÍ DVOU SKUPIN:

$pocetUspech = 0;
$pocetNeuspech = 0;

foreach ($body as $bod) {

    if ($bod >= 15) {

        $pocetUspech++;

    } else {

        $pocetNeuspech++;

    }

}

Vysvětlení:

Pokud má student alespoň 15 bodů,
zvýší se $pocetUspech.

Jinak se zvýší $pocetNeuspech.


============================================================
13. SČÍTÁNÍ HODNOT V POLI
============================================================

Když potřebujeme sečíst všechny hodnoty v poli,
použijeme proměnnou, do které postupně přičítáme.

Příklad:

$body = [10, 20, 30];

$soucet = 0;

foreach ($body as $bod) {

    $soucet = $soucet + $bod;

}

echo $soucet;

Výsledek: 60


VYSVĚTLENÍ KROK ZA KROKEM:

Na začátku:

$soucet = 0;

První hodnota je 10:

$soucet = 0 + 10;

Výsledek je 10.

Druhá hodnota je 20:

$soucet = 10 + 20;

Výsledek je 30.

Třetí hodnota je 30:

$soucet = 30 + 30;

Výsledek je 60.

Na konci máme celkový součet 60.


MŮŽEME TO ZKRÁTIT:

$soucet += $bod;

To je stejné jako:

$soucet = $soucet + $bod;


DŮLEŽITÉ:
Před cyklem musíme nastavit součet na 0.

Pokud bychom to neudělali, proměnná by nemusela
obsahovat správnou počáteční hodnotu.


============================================================
14. VÝPOČET PRŮMĚRU
============================================================

Průměr vypočítáme tak, že součet všech hodnot
vydělíme jejich počtem.

VZOREC:

průměr = součet / počet hodnot


PŘÍKLAD:

$body = [10, 20, 30];

$soucet = 0;

foreach ($body as $bod) {

    $soucet += $bod;

}

$prumer = $soucet / count($body);

echo $prumer;

Výpočet:

Součet = 60
Počet hodnot = 3

60 / 3 = 20

Výsledek: 20


ZAPAMATUJ SI:

$soucet = 0;

Tím připravíme proměnnou pro sčítání.

foreach ($body as $bod)

Projdeme všechny hodnoty.

$soucet += $bod;

Postupně je sečteme.

count($body)

Zjistíme počet hodnot.

$soucet / count($body)

Vypočítáme průměr.


============================================================
15. HLEDÁNÍ NEJVYŠŠÍ HODNOTY BEZ max()
============================================================

Pokud máme zakázáno použít funkci max(),
musíme nejvyšší hodnotu najít sami.

Použijeme proměnnou $maximum.

PŘÍKLAD:

$body = [10, 25, 15, 40, 20];

$maximum = 0;

foreach ($body as $bod) {

    if ($bod > $maximum) {

        $maximum = $bod;

    }

}

echo $maximum;

Výsledek: 40


VYSVĚTLENÍ:

$maximum = 0;

Na začátku nastavíme maximum na 0.

První hodnota je 10.

Je 10 větší než 0?
ANO.

Proto nastavíme maximum na 10.

Druhá hodnota je 25.

Je 25 větší než 10?
ANO.

Maximum bude 25.

Třetí hodnota je 15.

Je 15 větší než 25?
NE.

Maximum zůstane 25.

Čtvrtá hodnota je 40.

Je 40 větší než 25?
ANO.

Maximum bude 40.

Pátá hodnota je 20.

Je 20 větší než 40?
NE.

Maximum zůstane 40.

Výsledné maximum je 40.


ZAPAMATUJ SI:

1. Vytvoříme proměnnou pro maximum.
2. Nastavíme ji na počáteční hodnotu.
3. Projdeme celé pole pomocí foreach.
4. Porovnáme aktuální hodnotu s maximem.
5. Pokud je aktuální hodnota větší, přepíšeme maximum.
6. Na konci vypíšeme maximum.


POZOR:
V tomto příkladu začínáme od nuly, protože pracujeme
s kladnými počty bodů.

Kdyby pole mohlo obsahovat i záporná čísla,
bylo by bezpečnější začít první hodnotou z pole.


============================================================
16. POČÍTÁNÍ HODNOT PODLE PODMÍNKY
============================================================

Můžeme počítat, kolik hodnot splňuje určitou podmínku.

Například chceme zjistit, kolik studentů získalo
alespoň 25 bodů.

Příklad:

$body = [10, 25, 15, 40, 20];

$pocet = 0;

foreach ($body as $bod) {

    if ($bod >= 25) {

        $pocet++;

    }

}

echo $pocet;

Výsledek: 2

Protože hodnoty 25 a 40 splňují podmínku.


ROZDÍL MEZI POČÍTÁNÍM A SČÍTÁNÍM:

POČÍTÁNÍ:

$pocet = 0;

foreach ($body as $bod) {

    if ($bod >= 25) {

        $pocet++;

    }

}

Zjišťujeme, KOLIK hodnot splňuje podmínku.

SČÍTÁNÍ:

$soucet = 0;

foreach ($body as $bod) {

    $soucet += $bod;

}

Zjišťujeme, KOLIK JE SOUČET všech hodnot.


============================================================
17. FUNKCE round()
============================================================

Funkce round() zaokrouhluje číslo.

Základní zápis:

round($cislo, pocetDesetinnychMist)

Příklad:

$prumer = 18.56789;

echo round($prumer, 2);

Výsledek: 18.57

Číslo 2 znamená, že chceme dvě desetinná místa.

Další příklady:

round(18.567, 1) = 18.6

round(18.567, 2) = 18.57

round(18.567, 0) = 19


POZOR:
round() pouze zaokrouhluje.
Neprovádí součet ani výpočet průměru.


============================================================
18. HTML V PHP
============================================================

PHP může vypisovat také HTML značky.

Ty určují, jak bude obsah vypadat na webové stránce.

ZÁKLADNÍ ZNAČKY:

<br>
Zalomí řádek.

<h1>Text</h1>
Velký nadpis.

<h2>Text</h2>
Menší nadpis.

<p>Text</p>
Odstavec.

<ol>
Očíslovaný seznam.

<ul>
Seznam s odrážkami.

<li>Text</li>
Jedna položka seznamu.

<table>
Začátek tabulky.

<tr>
Řádek tabulky.

<td>
Buňka tabulky.

</table>
Konec tabulky.


PŘÍKLAD:

echo "<h2>Výsledky studentů</h2>";

echo "Počet bodů: 25<br>";

echo "<p>Student uspěl.</p>";


PROČ POUŽÍVÁME UZAVÍRACÍ ZNAČKY?

Například:

<h2>Výsledky</h2>

<h2> = začátek nadpisu
</h2> = konec nadpisu


============================================================
19. KOMENTÁŘE V PHP
============================================================

Komentáře slouží k poznámkám v kódu.

PHP je nevykonává.

JEDNOŘÁDKOVÝ KOMENTÁŘ:

// Toto je komentář

NEBO:

# Toto je také komentář


VÍCEŘÁDKOVÝ KOMENTÁŘ:

/*
Toto je
víceřádkový
komentář.
*/

Komentáře můžeme používat pro vysvětlení,
co jednotlivé části kódu dělají.


============================================================
20. NEJDŮLEŽITĚJŠÍ ZNAKY A OPERÁTORY
============================================================

$       označuje proměnnou

=       přiřazení hodnoty

==      porovnání, jestli se hodnoty rovnají

!=      nerovná se

>       větší než

<       menší než

>=      větší nebo rovno

<=      menší nebo rovno

+       sčítání

-       odčítání

*       násobení

/       dělení

.       spojování textu a hodnot

++      zvýšení o 1

--      snížení o 1

+=      přičtení k proměnné

-=      odečtení od proměnné

;       konec příkazu

{}      označují začátek a konec bloku kódu

[]      používáme například pro pole a indexy

()      používáme například u funkcí a podmínek


============================================================
21. NEJČASTĚJŠÍ CHYBY U TESTU
============================================================

CHYBA 1 – Zapomenuté $ u proměnné

ŠPATNĚ:
body = 20;

SPRÁVNĚ:
$body = 20;


CHYBA 2 – Zapomenutý středník

ŠPATNĚ:
$body = 20

SPRÁVNĚ:
$body = 20;


CHYBA 3 – Špatný index pole

Pole:

$body = [10, 20, 30];

První hodnota je $body[0], ne $body[1].


CHYBA 4 – Špatné použití count()

count($body) vrací počet hodnot.

Ne jejich součet.


CHYBA 5 – Zapomenuté počáteční nastavení

ŠPATNĚ:

foreach ($body as $bod) {

    $soucet += $bod;

}

SPRÁVNĚ:

$soucet = 0;

foreach ($body as $bod) {

    $soucet += $bod;

}


CHYBA 6 – Špatně napsaná podmínka

ŠPATNĚ:

if ($bod = 15)

SPRÁVNĚ:

if ($bod == 15)


CHYBA 7 – Špatně napsaný foreach

ŠPATNĚ:

foreach ($body $bod)

SPRÁVNĚ:

foreach ($body as $bod)


CHYBA 8 – Zapomenuté složené závorky

SPRÁVNĚ:

if ($bod >= 15) {

    echo "Uspěl";

}


CHYBA 9 – Špatné počítání

Pokud chceme zjistit počet hodnot,
musíme použít počítadlo:

$pocet = 0;

if ($bod >= 15) {

    $pocet++;

}


CHYBA 10 – Zaměnění součtu a počtu

$soucet += $bod;

Přičítá hodnotu.

$pocet++;

Přičítá pouze jedničku.


============================================================
22. VZOROVÝ POSTUP PRO ÚLOHU S BODY
============================================================

Pokud dostaneš podobné zadání jako na cvičení,
můžeš postupovat takto:

1. Vytvoř pole s hodnotami.

$body = [18, 24, 12, 30, 27, 9, 21, 15];


2. Přidej novou hodnotu.

$body[] = 24;


3. Zjisti počet hodnot.

echo count($body);


4. Vypiš první hodnotu.

echo $body[0];


5. Vypiš poslední hodnotu.

echo $body[count($body) - 1];


6. Vypiš všechny hodnoty.

foreach ($body as $bod) {

    echo $bod . "<br>";

}


7. Spočítej součet.

$soucet = 0;

foreach ($body as $bod) {

    $soucet += $bod;

}


8. Spočítej průměr.

$prumer = $soucet / count($body);


9. Spočítej úspěšné a neúspěšné.

$uspech = 0;
$neuspech = 0;

foreach ($body as $bod) {

    if ($bod >= 15) {

        $uspech++;

    } else {

        $neuspech++;

    }

}


10. Spočítej výborné výsledky.

$vyborne = 0;

foreach ($body as $bod) {

    if ($bod >= 25) {

        $vyborne++;

    }

}


11. Najdi nejvyšší hodnotu.

$maximum = 0;

foreach ($body as $bod) {

    if ($bod > $maximum) {

        $maximum = $bod;

    }

}


============================================================
23. CO SI URČITĚ ZAPAMATOVAT
============================================================

POLE:
$body = [10, 20, 30];

PŘIDÁNÍ DO POLE:
$body[] = 40;

POČET HODNOT:
count($body)

PRVNÍ HODNOTA:
$body[0]

POSLEDNÍ HODNOTA:
$body[count($body) - 1]

PROCHÁZENÍ POLE:
foreach ($body as $bod) {

}

PODMÍNKA:
if ($bod >= 15) {

}

JINAK:
else {

}

POČÍTÁNÍ:
$pocet++;

SČÍTÁNÍ:
$soucet += $bod;

PRŮMĚR:
$prumer = $soucet / count($body);

ZAOKROUHLENÍ:
round($prumer, 2);

MAXIMUM:
if ($bod > $maximum) {
    $maximum = $bod;
}

VÝPIS:
echo $bod;

ZALOMENÍ ŘÁDKU:
echo "<br>";


============================================================
KONEC TAHÁKU
============================================================

*/
?>