<?php
class Vehicle {
    public $make;
    public $model;

    public function __construct($make, $model) {
        $this->make = $make;
        $this->model = $model;
    }

    public function displayInfo() {
        echo "Make: {$this->make}, Model: {$this->model}<br>";
    }
}

class Car extends Vehicle {
    public $numberOfDoors;

    public function __construct($make, $model, $numberOfDoors) {
        parent::__construct($make, $model);
        $this->numberOfDoors = $numberOfDoors;
    }

    public function displayInfo() {
        parent::displayInfo();
        echo "Number of doors: {$this->numberOfDoors}<br>";
    }
}

$car = new Car("Toyota", "Corolla", 4);
$car->displayInfo();
