<?php

namespace App;

class Maybe
{
    private function __construct(private readonly mixed $value) {}

    public static function of(mixed $value): Maybe
    {
        return new self($value);
    }

    public function isNothing(): bool
    {
        return $this->value === null;
    }

    public function getOrElse(mixed $default): mixed
    {
        return $this->isNothing() ? $default : $this->value;
    }

    public function map(callable $callback): Maybe
    {
        return $this->isNothing() ? $this : self::of($callback($this->value));
    }

}