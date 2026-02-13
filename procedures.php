<?php

function afficherMessage(): void
{
    echo "Bienvenue en PHP";
}

afficherMessage();


function saluer(string $nom): void
{
    echo "Bonjour " . $nom;
}

saluer("Jean");