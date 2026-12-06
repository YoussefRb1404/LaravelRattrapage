<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Paramètres de calcul du score écologique (0 à 100)
    |--------------------------------------------------------------------------
    */
    'score_base' => 100,

    // Pénalité par kg de CO₂e total (plafonnée)
    'co2_penalite_par_kg' => 8.0,
    'co2_penalite_max' => 60.0,

    // Pénalité par tranche de 100 km parcourus (plafonnée)
    'distance_penalite_par_100km' => 3.0,
    'distance_penalite_max' => 30.0,

    // Bonus selon le label du produit
    'bonus_labels' => [
        'bio' => 12,
        'local' => 10,
        'equitable' => 8,
        'aucun' => 0,
    ],

    // Bonus si la chaîne est courte (<= 3 étapes) ou pénalité au-delà de 5 étapes
    'etapes_circuit_court_max' => 3,
    'etapes_circuit_court_bonus' => 5,
    'etapes_longues_seuil' => 5,
    'etapes_longues_penalite_par_etape' => 2,

    /*
    |--------------------------------------------------------------------------
    | Seuils de conversion du score (0-100) vers la note A à E
    |--------------------------------------------------------------------------
    */
    'seuils_grades' => [
        'A' => 80,
        'B' => 65,
        'C' => 50,
        'D' => 35,
        'E' => 0,
    ],
];
