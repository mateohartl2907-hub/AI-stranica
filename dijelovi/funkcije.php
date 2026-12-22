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
  echo formatirajCijenu(cijenaSPdv($usluga["cijena"])); 
 formatirajCijenu($usluga["cijena"]))
 echo zvjezdice($m["ocjena"]); 
 if (jeOtvoreno($dan, $sat))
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