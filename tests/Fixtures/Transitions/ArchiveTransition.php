<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Tests\Fixtures\Transitions;

use JustSteveKing\StateMachine\Contracts\StateContract;
use JustSteveKing\StateMachine\Contracts\TransitionContract;
use JustSteveKing\StateMachine\Tests\Fixtures\Events\PostArchivedEvent;
use JustSteveKing\StateMachine\Tests\Fixtures\States\ArchivedState;
use JustSteveKing\StateMachine\Tests\Fixtures\States\PublishedState;

final class ArchiveTransition implements TransitionContract
{
    /**
     * @return array<int, StateContract>
     */
    public function from(): array
    {
        return [new PublishedState()];
    }

    public function to(): StateContract
    {
        return new ArchivedState();
    }

    /**
     * @return class-string<PostArchivedEvent>
     */
    public function eventClass(): string
    {
        return PostArchivedEvent::class;
    }

    public function guard(mixed $context): ?string
    {
        return null;
    }
}
