<?php

namespace App\Services;

abstract class BaseService
{
    abstract public function name(): string;

    protected function log(string $message): void
    {
        error_log('[' . $this->name() . '] ' . $message);
    }
}
