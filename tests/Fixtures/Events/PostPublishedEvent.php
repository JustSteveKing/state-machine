<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Tests\Fixtures\Events;

use JustSteveKing\StateMachine\Events\DomainEvent;

final class PostPublishedEvent extends DomainEvent
{
    public function name(): string
    {
        return 'post.published';
    }
}
