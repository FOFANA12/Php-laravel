<?php
namespace PhpLaravel;

class Personne {
    public $nom;

    public function saluer(): string {
        return "Bonjour " . $this->nom;
    }
}

$personne1 = new Personne();
$personne1->nom = "Jean";
echo $personne1->saluer();


