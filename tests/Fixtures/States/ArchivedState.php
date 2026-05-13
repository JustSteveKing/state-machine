<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Tests\Fixtures\States;

use JustSteveKing\StateMachine\Contracts\StateContract;

final class ArchivedState implements StateContract
{
    public function value(): string
    {
        return 'archived';
    }

    public function label(): string
    {
        return 'Archived';
    }
}
