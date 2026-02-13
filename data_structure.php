<?php

// Exemple avec des valeurs numériques
$notes = [12, 15, 18];

echo $notes[0]; // 12


// Exemple avec des chaînes de caractères
$todos = ["Acheter", "Coder", "Tester"];

echo $todos[1]; // Coder




$user = [
    "nom" => "Dupont",
    "prenom" => "Jean",
    "age" => 30
];

echo $user["nom"];     // Dupont
echo $user["age"];     // 30


foreach ($user as $cle => $valeur) {
    echo $cle . " : " . $valeur . "<br>";
}


// Exemple simple
$notes = [
    [12, 15, 18],
    [10, 14, 16]
];


// Exemple plus concret
$users = [
    [
        "nom" => "Dupont",
        "age" => 30
    ],
    [
        "nom" => "Martin",
        "age" => 25
    ]
];

echo $users[0]["nom"]; // Dupont


