<?php

namespace App\Services;

use App\Contracts\Repository;
use App\Domain\Order;
use App\Domain\Status;

require_once __DIR__ . '/../helpers.php';

class OrderService extends BaseService implements Repository
{
    public function __construct(private Repository $repo) {}

    public function name(): string
    {
        return 'orders';
    }

    public function find(int $id): ?Order
    {
        return $this->repo->find($id);
    }

    public function save(Order $order): void
    {
        $this->repo->save($order);
    }

    /**
     * Deliberately branchy so the Quality tab has a non-trivial PHP method to measure.
     */
    public function transition(Order $order, Status $to): bool
    {
        $current = $order->status ?? Status::Pending;
        if ($current === Status::Cancelled) {
            return false;
        }
        if ($to === Status::Paid && $current !== Status::Pending) {
            return false;
        } elseif ($to === Status::Shipped && $current !== Status::Paid) {
            return false;
        }
        $this->log("order {$order->id()} -> {$to->value}");
        return true;
    }
}
