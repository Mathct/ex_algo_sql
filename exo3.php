<?php

const tab = [2, 5, 8, 12, 16, 23, 38, 56, 72, 91];

function rechercheIterative(array $tab, int $cible): int {
    $gauche = 0;
    $droite = count($tab) - 1;
    $etapes = 0;

    while ($gauche <= $droite) {
    $etapes++;
    $milieu = intdiv($gauche + $droite, 2);

        if ($tab[$milieu] === $cible) {
            echo "Trouvé à l'index $milieu en $etapes étapes\n";
            return $milieu;

        } elseif ($tab[$milieu] < $cible) {
            $gauche = $milieu + 1;
        } else {
            $droite = $milieu - 1;
        }
    }

    echo "Non trouvé ($etapes étapes)\n";
    return -1;
}

rechercheIterative(tab, 599);