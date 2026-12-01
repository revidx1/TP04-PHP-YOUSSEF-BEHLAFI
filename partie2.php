
<?php

// 2.1 Constructeur avec valeurs par défaut

class Voiture {
    public function __construct(
        public string $couleur = "Blanche",
        public int $vitesse = 0
    ) {}

    public function afficher(): void {
        echo "Couleur : {$this->couleur} | ";
        echo "Vitesse : {$this->vitesse} km/h" . PHP_EOL;
    }

    public function __destruct() {
        echo "Voiture {$this->couleur} détruite." . PHP_EOL;
    }
}

$v1 = new Voiture();
$v2 = new Voiture("Rouge", 50);

$v1->afficher();
$v2->afficher();


// 2.2 Un seul constructeur pour Personne

class Personne {
    public function __construct(
        public string $nom = "",
        public string $prenom = ""
    ) {
        echo "Création " . __CLASS__ . PHP_EOL;
    }

    public static function depuisTableau(array $data): Personne {
        return new Personne(
            $data["nom"] ?? "",
            $data["prenom"] ?? ""
        );
    }
}

$p1 = new Personne();
$p2 = new Personne("Hachimi", "Sara");

$p3 = Personne::depuisTableau([
    "nom" => "Amrani",
    "prenom" => "Youssef"
]);

echo $p2->prenom . " " . $p2->nom . PHP_EOL;
