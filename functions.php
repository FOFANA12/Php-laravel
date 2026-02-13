<?php

function retournerMessage(): string
{
    return "Bienvenue en PHP";
}

afficherMessage();


function retournerSalut(string $nom): string
{
    return "Bonjour " . $nom;
}

function multiplier(int $a, int $b): int
{
    return $a * $b;
}

saluer("Jean");