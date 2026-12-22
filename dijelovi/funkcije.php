<?php
const PDV = 0.25;

function cijenaSPdv($cijena) {
    return $cijena * (1 + PDV);
}

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

function zvjezdice($ocjena, $najvise = 5) {
    // petljom od 1 do $najvise slaži tekst: "★" kad je $i <= $ocjena, inače "☆"
    // na kraju vrati cijeli tekst s return (u funkciji nema echo)
}

function jeOtvoreno($dan, $sat) {
    // pon–pet od 8 do 16 i subota od 9 do 13: return true; inače return false
}

?>

<?php
const PDV = 0.25;

function cijenaSPdv(float $cijena, ?float $stopa = null): float {
    $stopa = $stopa ?? PDV;
    return $cijena * (1 + $stopa);
}

function formatirajCijenu(float $iznos): string {
    return number_format($iznos, 2, ',', '.') . ' €';
}

function zvjezdice(int|float $ocjena, int $maks = 5): string {
    $pune = max(0, min($maks, (int) round($ocjena)));
    $prazne = $maks - $pune;
    return str_repeat('★', $pune) . str_repeat('☆', $prazne);
}

function jeOtvoreno(int $dan, int $sat): bool {
    if ($dan >= 1 && $dan <= 5) {
        return $sat >= 8 && $sat < 16;
    }
    return false;
}

?>

<?php

function pozdravPremaSatu($sat) {
    if ($sat < 12) {
        return "Dobro jutro";
    } elseif ($sat < 18) {
        return "Dobar dan";
    }
    return "Dobra večer";
}

?>