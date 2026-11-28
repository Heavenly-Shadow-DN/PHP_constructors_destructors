<?php

// Задание 2. Класс «Корзина товаров»
// В конструктор передаётся массив товаров [$name => $price].
// Деструктор выводит итог корзины.

class Cart
{
    private array $items;

    public function __construct(array $items = [])
    {
        $this->items = $items;
        echo "Корзина создана, товаров: " . count($this->items) . PHP_EOL;
    }

    public function addItem(string $name, float $price): void
    {
        // * бонусное задание: запрещаем отрицательную цену
        if ($price < 0) {
            throw new InvalidArgumentException("Цена не может быть отрицательной: $price");
        }
        $this->items[$name] = $price;
        echo "Добавлен товар: $name ($price руб.)" . PHP_EOL;
    }

    public function removeItem(string $name): void
    {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
            echo "Товар удалён: $name" . PHP_EOL;
        } else {
            echo "Товара нет в корзине: $name" . PHP_EOL;
        }
    }

    public function getTotal(): float
    {
        return array_sum($this->items);
    }

    public function __destruct()
    {
        $total = number_format(array_sum($this->items), 2);
        echo "Корзина закрыта. Товаров: " . count($this->items) . ", сумма: $total руб." . PHP_EOL;
    }
}

// Демонстрация работы
$cart = new Cart(['Хлеб' => 45.5, 'Молоко' => 89.9]);

$cart->addItem('Яблоки', 120.0);
$cart->removeItem('Молоко');
$cart->removeItem('Мороженое'); // товара нет

echo "Итоговая сумма: " . $cart->getTotal() . " руб." . PHP_EOL;

// Бонус: попытка добавить товар с отрицательной ценой
try {
    $cart->addItem('Подарок', -10.0);
} catch (InvalidArgumentException $e) {
    echo "Ошибка: " . $e->getMessage() . PHP_EOL;
}

// Деструктор сработает в конце скрипта

/*

Вывод в терминале:
Корзина создана, товаров: 2
Добавлен товар: Яблоки (120 руб.)
Товар удалён: Молоко
Товара нет в корзине: Мороженое
Итоговая сумма: 165.5 руб.
Ошибка: Цена не может быть отрицательной: -10
Корзина закрыта. Товаров: 2, сумма: 165.50 руб.

*/
