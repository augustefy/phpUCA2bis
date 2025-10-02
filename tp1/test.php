<?php

$TMessage = [
    'division par zero',
    'valeur invalide'
];

require 'erreur.php';

echo 'oui';

try {

    function pourcentageAvis(string $typeAvis, int $nbAvisFav, int $nbAvisDefav): string{
        $total = $nbAvisFav + $nbAvisDefav;

        if ($total === 0) {
            return "Aucun avis n'a été donné.";
        }

        switch (strtolower($typeAvis)) {
            case 'favorable':
                $pourcentage = ($nbAvisFav / $total)  * 100;
                break;
            case 'defavorable':
                $pourcentage = ($nbAvisDefav / $total)* 100;
                break;
            default:
                return "Type d'avis inconnu : $typeAvis (utiliser 'favorable' ou 'defavorable').";
        }

        return "Le pourcentage d'avis de type $typeAvis est de : " . round($pourcentage, 2) . "%";
    }
    echo $TMessage;
}catch(\Cassandra\Exception\DivideByZeroException $e){
    echo $e->getMessage();
}

echo pourcentageAvis('défavorable', 10, 90);
