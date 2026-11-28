<?php

// Задание 3. Наследование: «Сотрудник» и «Менеджер»
// Manager вызывает parent::__construct() и переопределяет getInfo().
// Полиморфизм показан через массив объектов разных классов.

class Employee
{
    public function __construct(
        protected string $name,
        protected float $salary
    ) {
    }

    public function getInfo(): string
    {
        return "Сотрудник: {$this->name}, зарплата: {$this->salary} руб.";
    }
}

class Manager extends Employee
{
    public function __construct(string $name, float $salary, private string $department)
    {
        parent::__construct($name, $salary); // вызов конструктора родителя
    }

    public function getInfo(): string
    {
        return "Менеджер: {$this->name}, зарплата: {$this->salary} руб., отдел: {$this->department}";
    }

    public function __destruct()
    {
        echo "Менеджер {$this->name} освобождён от должности" . PHP_EOL;
    }
}

// Полиморфизм: массив объектов разных классов
$staff = [
    new Employee('Олег Иванов', 50000),
    new Manager('Мария Петрова', 90000, 'Продажи'),
    new Manager('Иван Смирнов', 95000, 'IT'),
];

foreach ($staff as $person) {
    echo $person->getInfo() . PHP_EOL;
}

// Деструкторы Manager сработают в конце скрипта

/*

Вывод в терминале:
Сотрудник: Олег Иванов, зарплата: 50000 руб.
Менеджер: Мария Петрова, зарплата: 90000 руб., отдел: Продажи
Менеджер: Иван Смирнов, зарплата: 95000 руб., отдел: IT
Менеджер Мария Петрова освобождён от должности
Менеджер Иван Смирнов освобождён от должности

*/
