<?php

// Procedural helpers in a namespace-less file — surface under a synthetic `helpers` module type.

function money_round(int $cents): int
{
    return (int) round($cents / 10) * 10;
}

function slugify(string $text): string
{
    $lower = strtolower(trim($text));
    return preg_replace('/[^a-z0-9]+/', '-', $lower);
}
