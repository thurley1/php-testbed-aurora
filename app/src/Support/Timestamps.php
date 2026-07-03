<?php

namespace App\Support;

trait Timestamps
{
    private ?int $createdAt = null;
    private ?int $updatedAt = null;

    public function touch(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = time();
        }
        $this->updatedAt = time();
    }
}
