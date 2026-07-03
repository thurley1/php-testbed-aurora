<?php

namespace App\Domain;

enum Status: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Shipped = 'shipped';
    case Cancelled = 'cancelled';

    public function isTerminal(): bool
    {
        return $this === self::Shipped || $this === self::Cancelled;
    }
}
