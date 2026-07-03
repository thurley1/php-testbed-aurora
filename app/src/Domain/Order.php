<?php

namespace App\Domain;

use App\Support\Money;

class Order
{
    /** @var array<int, array{sku: string, qty: int, price: int}> */
    private array $lines = [];

    public function __construct(private int $id, private Status $status = Status::Pending) {}

    public function addLine(string $sku, int $qty, int $price): void
    {
        $this->lines[] = ['sku' => $sku, 'qty' => $qty, 'price' => $price];
    }

    public function total(): Money
    {
        $cents = 0;
        foreach ($this->lines as $line) {
            $cents += $line['qty'] * $line['price'];
        }
        return new Money($cents);
    }

    public function id(): int
    {
        return $this->id;
    }
}
