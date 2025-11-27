<?php
$animal = new class("Cat") {
    public $species;

    public function __construct($species) {
        $this->species = $species;
    }

    public function makeSound() {
        if ($this->species === "Cat") {
            echo "Meow!<br>";
        } elseif ($this->species === "Dog") {
            echo "Woof!<br>";
        } else {
            echo "Unknown sound!<br>";
        }
    }
};

$animal->makeSound();
