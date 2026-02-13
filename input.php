<?php

// Entrée via la console
$nomConsole = readline("Entrez votre nom : ");
echo "Bonjour (console) : " . $nomConsole . PHP_EOL;

// Entrées via l'URL (GET)
// Exemple : index.php?nom=Jean&age=25
$nomGet = $_GET['nom'] ?? '';
$ageGet = $_GET['age'] ?? '';

echo "Nom (GET) : " . $nomGet . "<br>";
echo "Âge (GET) : " . $ageGet . "<br>";


// Entrée via un formulaire (POST)
$nomPost = $_POST['nom'] ?? '';

echo "Nom (POST) : " . $nomPost;





