<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Tests\Fixtures\States;

use JustSteveKing\StateMachine\Contracts\StateContract;

final class DraftState implements StateContract
{
    public function value(): string
    {
        return 'draft';
    }

    public function label(): string
    {
        return 'Draft';
    }
}
