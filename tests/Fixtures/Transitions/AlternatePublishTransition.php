<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Tests\Fixtures\Transitions;

use JustSteveKing\StateMachine\Contracts\StateContract;
use JustSteveKing\StateMachine\Contracts\TransitionContract;
use JustSteveKing\StateMachine\Tests\Fixtures\Events\PostPublishedEvent;
use JustSteveKing\StateMachine\Tests\Fixtures\States\DraftState;
use JustSteveKing\StateMachine\Tests\Fixtures\States\PublishedState;

final class AlternatePublishTransition implements TransitionContract
{
    /**
     * @return array<int, StateContract>
     */
    public function from(): array
    {
        return [new DraftState()];
    }

    public function to(): StateContract
    {
        return new PublishedState();
    }

    /**
     * @return class-string<PostPublishedEvent>
     */
    public function eventClass(): string
    {
        return PostPublishedEvent::class;
    }

    public function guard(mixed $context): ?string
    {
        if (! is_array($context) || ($context['can_publish'] ?? false) !== true) {
            return 'context missing can_publish=true';
        }

        return null;
    }
}
