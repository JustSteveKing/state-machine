<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Contracts;

interface StateMachineContract
{
    /**
     * Returns the transition definitions for this machine
     *
     * @return array<int,TransitionContract>
     */
    public function transitions(): array;

    /**
     * Returns the current state of the entity being governed
     *
     * @return StateContract
     */
    public function currentState(): StateContract;
}
