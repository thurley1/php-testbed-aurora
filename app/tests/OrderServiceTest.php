<?php

namespace App\Tests;

use App\Domain\Order;
use App\Domain\Status;
use App\Services\OrderService;
use PHPUnit\Framework\TestCase;

class OrderServiceTest extends TestCase
{
    public function testTotalSumsLines(): void
    {
        $order = new Order(1);
        $order->addLine('a', 2, 500);
        $order->addLine('b', 1, 250);

        $this->assertSame('$12.50', $order->total()->format());
    }

    public function testTransitionRejectsCancelled(): void
    {
        $order = new Order(2, Status::Cancelled);
        $service = new OrderService(new InMemoryRepo());

        $this->assertFalse($service->transition($order, Status::Paid));
        $this->assertCount(0, $service->all());
        $this->assertInstanceOf(OrderService::class, $service);
    }
}

class InMemoryRepo implements \App\Contracts\Repository
{
    private array $store = [];

    public function find(int $id): ?Order
    {
        return $this->store[$id] ?? null;
    }

    public function save(Order $order): void
    {
        $this->store[$order->id()] = $order;
    }

    public function all(): array
    {
        return array_values($this->store);
    }
}
