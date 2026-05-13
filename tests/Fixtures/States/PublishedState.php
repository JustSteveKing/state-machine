<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Tests\Fixtures\States;

use JustSteveKing\StateMachine\Contracts\StateContract;

final class PublishedState implements StateContract
{
    public function value(): string
    {
        return 'published';
    }

    public function label(): string
    {
        return 'Published';
    }
}
