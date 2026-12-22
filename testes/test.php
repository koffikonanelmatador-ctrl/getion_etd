
<?php

function calculerTotal($depenses) {
    $total = 0;

    foreach ($depenses as $depense) {
        $total += $depense["montant"];
    }

    return $total;
}

// Notre première dépense de test
$depenses = [
    ["categorie" => "Transport", "montant" => 500],
    ["categorie" => "Nourriture", "montant" => 1500],
    ["categorie" => "Internet", "montant" => 1000]
];

// Vérifier le résultat
$resultat = calculerTotal($depenses);

if ($resultat === 3000) {
    echo "TEST REUSSI : le total est correct.";
} else {
    echo "TEST ECHOUE : le total est incorrect.";
    exit(1);
}

