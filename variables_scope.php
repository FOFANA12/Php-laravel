<?php

// Variable locale
function test()
{
    $message = "Bonjour";
    echo $message;
}

test();
echo $message; // ❌ Erreur : variable inaccessible


// Variable globale
$nom = "Jean";

function afficherNom()
{
    global $nom;
    echo $nom;
}
afficherNom($nom);

// Bonne pratique
function afficherAvecParam(string $nom)
{
    echo $nom;
}
afficherAvecParam($nom);