<?php
class Cart {
    private array $items = [];

    public function __construct(array $items = []) {
        $this->items = $items;
    }

    public function addItem(string $name, float $price): void {
        if ($price < 0) {
            throw new InvalidArgumentException("Цена не может быть отрицательной: $price");
        }
        $this->items[$name] = $price;
    }

    public function removeItem(string $name): void {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
        }
    }

    public function getTotal(): float {
        return array_sum($this->items);
    }

    public function __destruct() {
        $n = count($this->items);
        $sum = $this->getTotal();
        echo "Корзина закрыта. Товаров: {$n}, сумма: {$sum} руб.<br>";
    }
}

$cart = new Cart(['Хлеб' => 50, 'Молоко' => 80]);
$cart->addItem('Сыр', 300);
$cart->addItem('Яблоки', 120);
$cart->removeItem('Молоко');

echo "Сумма: " . $cart->getTotal() . " руб.<br>";


try {
    $cart->addItem('Бракованный товар', -100);
} catch (InvalidArgumentException $e) {
    echo "Ошибка: " . $e->getMessage() . "<br>";
}
