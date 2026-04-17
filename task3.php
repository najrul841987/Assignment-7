<?php
class Vehicle {
    // protected property
    protected $brand;

    public function __construct($brand) {
        $this->brand = $brand;
    }
}

class Car extends Vehicle {
    // private property
    private $model;

    public function __construct($brand, $model) {
        // Call parent constructor
        parent::__construct($brand);
        $this->model = $model;
    }

    public function displayDetails() {
        echo "This is a " . $this->brand . " " . $this->model . ".";
    }
}

// Usage
$car = new Car("Toyota", "Corolla");
$car->displayDetails();
?>