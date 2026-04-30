<?php

$tab = [1, [2, [3, 4]], [5, 6]];

function aplatir($tab) {
    $resultat = [];

    foreach ($tab as $element) {
        if (is_array($element)) 
        {
            
        $sousTableau = aplatir($element);
                      
        foreach ($sousTableau as $value) {
            $resultat[] = $value;
        }
        } 
        
        else 
        {
            $resultat[] = $element;
        }
    }

    return $resultat;
}


var_dump(aplatir($tab));