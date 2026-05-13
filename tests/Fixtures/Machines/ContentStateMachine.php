<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Tests\Fixtures\Machines;

use JustSteveKing\StateMachine\Contracts\StateContract;
use JustSteveKing\StateMachine\Contracts\StateMachineContract;
use JustSteveKing\StateMachine\Contracts\TransitionContract;

final readonly class ContentStateMachine implements StateMachineContract
{
    /**
     * @param array<int, TransitionContract> $transitions
     */
    public function __construct(
        private StateContract $currentState,
        private array $transitions,
    ) {}

    /**
     * @return array<int, TransitionContract>
     */
    public function transitions(): array
    {
        return $this->transitions;
    }

    public function currentState(): StateContract
    {
        return $this->currentState;
    }
}
