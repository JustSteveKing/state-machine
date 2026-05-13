<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Contracts;

interface StateContract
{
    public function value(): string;

    public function label(): string;
}
