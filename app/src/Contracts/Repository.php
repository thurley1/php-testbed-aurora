<?php

namespace App\Contracts;

use App\Domain\Order;

interface Repository
{
    public function find(int $id): ?Order;

    public function save(Order $order): void;
}
