<?php
$usluge = ["Procjena rizika", "Sigurnosna analiza", "Edukacija zaposlenika"];

echo $usluge[0];         // Procjena rizika – prvi element ima indeks 0
echo count($usluge);     // 3
$usluge[] = "Testiranje lozinki"; // dodaje element na kraj
$usluge[1] = "Analiza mreže";    // mijenja postojeći element

echo "<pre>";
print_r($usluge);        // ispis cijelog niza, za provjeru
echo "</pre>";
?>

<?php
$dani = [
    "Ponedjeljak",
    "Utorak",
    "Srijeda",
    "Četvrtak",
    "Petak",
    "Subota",
    "Nedjelja"
];

echo "Prvi dan: " . $dani[0] . "<br>";
echo "Zadnji dan: " . $dani[count($dani) - 1] . "<br><br>";

for ($i = 0; $i < count($dani); $i++) {
    echo ($i + 1) . ". " . $dani[$i] . "<br>";
}
?>

<?php
$tvrtka = [
    "naziv" => "Sigurnost d.o.o.",
    "grad" => "Zagreb",
    "godinaOsnutka" => 2018
];

echo "{$tvrtka['naziv']} iz grada {$tvrtka['grad']} radi od {$tvrtka['godinaOsnutka']}.<br><br>";
$tvrtka["email"] = "info@sigurnost.hr";

foreach ($tvrtka as $kljuc => $vrijednost) {
    echo "$kljuc: $vrijednost<br>";
}
?>

<?php
foreach ($usluge as $usluga) {
    echo "<li>$usluga</li>";
}

foreach ($usluge as $indeks => $usluga) {
    echo ($indeks + 1) . ". $usluga<br>"; // 1. Procjena rizika ...
}
?>


$brojevi = [4, 8, 15, 16, 23];
$brojevi[] = 42;
$brojevi[1] = 9;

<?php
$usluge = [
    ["naziv" => "Procjena rizika",       "cijena" => 450],
    ["naziv" => "Sigurnosna analiza",    "cijena" => 1280],
    ["naziv" => "Edukacija zaposlenika", "cijena" => 300],
];

$ukupno = 0;
$najskuplja = $usluge[0]; 
$jeftinijeOd500 = 0;

foreach ($usluge as $usluga) {
   
    $ukupno += $usluga["cijena"];

    if ($usluga["cijena"] > $najskuplja["cijena"]) {
        $najskuplja = $usluga;
    }

    if ($usluga["cijena"] < 500) {
        $jeftinijeOd500++;
    }
}

echo "Ukupna cijena svih usluga: " . $ukupno . " €<br>";
echo "Najskuplja usluga: " . $najskuplja["naziv"] . " (" . $najskuplja["cijena"] . " €)<br>";
echo "Broj usluga jeftinijih od 500 €: " . $jeftinijeOd500;
?>

<?php
$ocjene = [4, 5, 3, 5, 2];
$prosjek = array_sum($ocjene) / count($ocjene);
echo "Prosjek: " . number_format($prosjek, 2, ",", "") . "<br>";
rsort($ocjene);
echo "Ocjene silazno: " . implode(", ", $ocjene) . "<br>";
$tekst = "HTML,CSS,PHP,SQL";
$tehnologije = explode(",", $tekst);

echo "<ul>";
foreach ($tehnologije as $tech) {
    echo "<li>$tech</li>";
}
echo "</ul>";
?>