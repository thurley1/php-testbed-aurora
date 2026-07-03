<?php

namespace App\Support;

/**
 * A tiny money value object. Exercises a heredoc (which the sanitizer must blank so the `if`/`for`
 * keywords inside it don't inflate complexity) and a branchy formatter.
 */
class Money
{
    use Timestamps;

    public function __construct(private int $cents, private string $currency = 'USD') {}

    public function format(): string
    {
        $amount = $this->cents / 100;
        if ($this->currency === 'USD') {
            $symbol = '$';
        } elseif ($this->currency === 'EUR') {
            $symbol = "\u{20AC}";
        } else {
            $symbol = $this->currency . ' ';
        }
        return $symbol . number_format($amount, 2);
    }

    public function describe(): string
    {
        // The keywords inside this heredoc must NOT be counted as branches.
        return <<<TEXT
            if while for foreach && || switch case
            This money object holds {$this->cents} cents.
            TEXT;
    }
}
