<?php
// car.php
// This file defines a Car class that represents a car object

class Car {

    // Properties of the car
    public $make;
    public $model;
    public $year;

    // Constructor method to initialize the properties when a new object is created
    public function __construct($make, $model, $year) {
        $this->make = $make;
        $this->model = $model;
        $this->year = $year;
    }

    // Method to return the car information as a formatted string
    public function getCarInfo() {
        return "Car: {$this->year} {$this->make} {$this->model}";
    }
}
?>
