
<?php

// 6.1 Animal et ses classes filles

class Animal {
    public function manger(): void {
        echo "Je mange." . PHP_EOL;
    }
}

class Chien extends Animal {
    public function aboyer(): void {
        echo "Wouf !" . PHP_EOL;
    }
}

class Chat extends Animal {
    public function miauler(): void {
        echo "Miaou !" . PHP_EOL;
    }
}

$c = new Chien();
$c->manger();
$c->aboyer();

$chat = new Chat();
$chat->manger();
$chat->miauler();


// 6.2 Personne et Etudiant

class Personne {
    public function __construct(
        protected string $nom,
        protected string $prenom,
        protected string $dateNaissance
    ) {}

    protected function getAge(): int {
        $naissance = new DateTime($this->dateNaissance);
        $aujourdhui = new DateTime();

        return $naissance->diff($aujourdhui)->y;
    }

    public function __toString(): string {
        return $this->prenom . " " . $this->nom .
            " (" . $this->getAge() . " ans)";
    }
}

class Etudiant extends Personne {
    private string $cne;

    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $cne
    ) {
        parent::__construct($nom, $prenom, $dateNaissance);
        $this->cne = $cne;
    }

    public function getCne(): string {
        return $this->cne;
    }

    public function __toString(): string {
        return parent::__toString() . " | CNE : " . $this->cne;
    }
}

$etudiants = [];

$etudiants[] = new Etudiant("Hachimi", "Sara", "2000-05-14", "CNE001");
$etudiants[] = new Etudiant("Amrani", "Youssef", "2002-03-20", "CNE002");
$etudiants[] = new Etudiant("Bennani", "Ahmed", "2001-07-10", "CNE003");
$etudiants[] = new Etudiant("Alaoui", "Salma", "2003-01-15", "CNE004");
$etudiants[] = new Etudiant("Fassi", "Omar", "2002-11-25", "CNE005");

foreach ($etudiants as $e) {
    echo $e . PHP_EOL;
}


// 6.3 final et readonly

class Base {
    final public function afficher(): void {
        echo "Méthode finale" . PHP_EOL;
    }
}

final class Outil {
    public const VERSION = "1.0";
}

class Produit {
    public function __construct(
        public readonly string $reference
    ) {}
}

$p = new Produit("REF-001");
echo $p->reference . PHP_EOL;

// $p->reference = "REF-002"; // Erreur : readonly
