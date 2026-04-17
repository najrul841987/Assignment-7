
<?php
class Employee {
    private $name;
    private $salary;

    // Constructor to initialize values
    public function __construct($name, $salary) {
        $this->name = $name;
        $this->salary = $salary;
    }

    // Method to add bonus to salary
    public function updateSalary($amount) {
        $this->salary += $amount;
    }

    // Method to display employee details
    public function getDetails() {
        echo "Name: " . $this->name . "<br>";
        echo "Salary: " . $this->salary . "<br>";
    }
}

// Usage
$employee = new Employee("Alice", 5000);
$employee->updateSalary(1000);
$employee->getDetails();
?>
