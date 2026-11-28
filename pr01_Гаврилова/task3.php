<?php
class Employee {
    public function __construct(
        protected string $name,
        protected float $salary
    ) {}

    public function getInfo(): string {
        return "Сотрудник: {$this->name}, зарплата: {$this->salary} руб.";
    }
}

class Manager extends Employee {
    public function __construct(
        string $name,
        float $salary,
        private string $department
    ) {
        parent::__construct($name, $salary);
    }

    public function getInfo(): string {
        return "Менеджер: {$this->name}, отдел: {$this->department}, зарплата: {$this->salary} руб.";
    }

    public function __destruct() {
        echo "Менеджер {$this->name} освобождён от должности<br>";
    }
}

$people = [
    new Employee('Иван', 50000),
    new Manager('Анна', 80000, 'Продажи'),
    new Manager('Пётр', 95000, 'IT'),
];

foreach ($people as $p) {
    echo $p->getInfo() . "<br>"; 
}