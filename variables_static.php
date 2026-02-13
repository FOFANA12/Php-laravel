<?php

// Sans static
function compteur1(): void
{
    $c = 0;
    $c++;
    echo $c . PHP_EOL;
}

compteur1(); // 1
compteur1(); // 1
compteur1(); // 1


// Avec static
function compteur2(): void
{
    static $c = 0;
    $c++;
    echo $c . PHP_EOL;
}

compteur2(); // 1
compteur2(); // 2
compteur2(); // 3
