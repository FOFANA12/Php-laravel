<?php
namespace PhpLaravel\POO;

class Personne
{
    // Constantes
    public const ESPECE = "Humain";


    // Attributs
    private string $nom; // accessible uniquement dans la classe
    protected int $age; // accessible dans la classe et héritage
    public string $email; // accessible partout

    public static int $compteur = 0;  // propriété partagée


    // Constructeur
    public function __construct(string $nom, int $age, string $email)
    {
        $this->nom = $nom;
        $this->age = $age;
        $this->email = $email;

        self::$compteur++;
    }


    // Méthodes publiques

    public function saluer(): string
    {
        return "Bonjour, je suis " . $this->nom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }


    // Méthodes protégées

    protected function verifierAge(): bool
    {
        return $this->age >= 18;
    }


    // Méthodes privées

    private function formaterNom(): string
    {
        return strtoupper($this->nom);
    }


    // Méthodes statiques

    
    public static function totalPersonnes(): int
    {
        return self::$compteur;
    }
}
