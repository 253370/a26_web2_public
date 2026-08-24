<?php
$jeux = [
    "Zelda" => ["NES", "SNES", "N64", "Switch"],
    "Mario" => ["NES", "SNES", "N64", "Switch"],
    "Peach" => ["NES", "SNES", "N64", "Switch"]
];
$jeux["Zelda"]; // ["NES", "SNES", "N64", "Switch"]
$jeux["Zelda"][1]; // "SNES"
$nom = "Alice";

echo "<ul>";
foreach ($jeux as $personnages => $consoles) {
    $consolesString = "";

    foreach ($consoles as  $console) {
        $consolesString .= $console .  " , ";
    }

    $consolesString = substr($consolesString,0,-2);
    echo "<li>" . $personnages . " ; " . $consolesString . "</li>";
}
echo "</ul>";
?>







<?php

class SerieJeux {
    public string $nom;

    public function __construct(string $nom) {
        $this->nom = $nom;
    }

    public function getNom(){
        return $this->nom;
    }

    public function afficher() {
        echo "<h1>" . $this->getNom() . "</h1>";
    }
}

$serie = new SerieJeux("The Legend of Zelda");
$serie ->afficher()
?>