<?php

// Задание 1. Класс «Пользователь»
// Конструктор принимает login, password, email и инициализирует свойства.
// Деструктор выводит сообщение об удалении пользователя.

class User
{
    public string $login;
    public string $password;
    public string $email;

    public function __construct(string $login, string $password, string $email)
    {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
        echo "Создан пользователь {$login}" . PHP_EOL;
    }

    public function __destruct()
    {
        echo "Пользователь {$this->login} удалён из системы" . PHP_EOL;
    }

    public function showInfo(): void
    {
        echo "Логин: {$this->login}" . PHP_EOL;
        echo "Пароль: ****" . PHP_EOL;
        echo "Email: {$this->email}" . PHP_EOL;
    }
}

// Два объекта и демонстрация работы класса
$u1 = new User('ivan_petrov', 'qwerty123', 'ivan@example.com');
$u2 = new User('anna_s', 'secret555', 'anna@example.com');

$u1->showInfo();
echo PHP_EOL;
$u2->showInfo();
echo PHP_EOL;

// Демонстрация вызова деструктора через unset()
unset($u1);
echo 'Скрипт ещё работает, но $u1 уже удалён (unset)' . PHP_EOL;

// Деструктор $u2 сработает автоматически в конце скрипта

/*

Вывод в терминале:
Создан пользователь ivan_petrov
Создан пользователь anna_s
Логин: ivan_petrov
Пароль: ****
Email: ivan@example.com

Логин: anna_s
Пароль: ****
Email: anna@example.com

Пользователь ivan_petrov удалён из системы
Скрипт ещё работает, но $u1 уже удалён (unset)
Пользователь anna_s удалён из системы

*/
