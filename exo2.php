<?php

function peutPasser($etat)
{

    return $etat === 'VERT';

}


function prochainEtat($etat)
{
    $transitions = ['VERT' => 'ORANGE', 
                    'ORANGE' => 'ROUGE',
                    'ROUGE' => 'VERT'];
    
    $resultat = '';

    foreach ($transitions as $key => $value) {
        
        if ($etat == $key)
        {
            $resultat = $value;

            break;
        }

    }


    return $resultat;
}



$etat_de_depart = 'ROUGE';

$text = ['VERT' => 'tu peux passer', 
        'ORANGE' => 'tu vas devoir t\'arreter',
        'ROUGE' => 'tu dois t\'arrêter'];

echo "{$etat_de_depart} {$text[$etat_de_depart]} <br>";

for($i = 1; $i<= 5; $i++)
{
    $prochain = prochainEtat($etat_de_depart);
    echo "{$prochain} {$text[$prochain]} <br>";

    $etat_de_depart = $prochain;
}





