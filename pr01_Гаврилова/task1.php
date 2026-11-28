<?php
class User {
    public function __construct(
        private string $login,
        private string $password,
        private string $email
    ) {}

    public function showInfo(): void {
        echo "Логин: {$this->login}<br>";
        echo "Пароль: " . str_repeat('*', strlen($this->password)) . "<br>";
        echo "Email: {$this->email}<br><br>";
    }

    public function __destruct() {
        echo "Пользователь {$this->login} удалён из системы<br>";
    }
}

$u1 = new User('ivan_petrov', 'secret123', 'ivan@example.com');
$u2 = new User('anna_smirnova', 'pass456', 'anna@example.com');

$u1->showInfo();
$u2->showInfo();

unset($u1);
echo "--- после unset(u1) ---<br>";

