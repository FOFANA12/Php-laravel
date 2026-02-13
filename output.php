<?php

// Sorties simples
echo "Bonjour PHP<br>";

// Affichage de variables
$nom = "Dupont";
$prenom = "Jean";
$age = 25;

// echo : peut afficher plusieurs éléments
echo "Nom : ", $nom, " | Prénom : ", $prenom, " | Âge : ", $age, "<br>";

// Même affichage avec print (concaténation obligatoire)
print "Nom : " . $nom . " | Prénom : " . $prenom . " | Âge : " . $age . "<br>";

// Affichage pour le debug
var_dump($age);
echo "<br>";

// Affichage lisible des tableaux
$notes = [12, 15, 18];
print_r($notes);


