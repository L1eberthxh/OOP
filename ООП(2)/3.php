<?php
class Shape {
    public final function area() {
        return 0;
    }
}

class Circle extends Shape {
    private $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

  
}


    public function area() {
        return 0;
    }
}

class CircleFixed extends ShapeFixed {
    private $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

    public function area() {
        return pi() * $this->radius * $this->radius;
    }
}

$circle = new CircleFixed(5);
echo "Area of circle: " . $circle->area() . "<br>";
