<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Contracts;

use JustSteveKing\StateMachine\Events\DomainEvent;

interface TransitionContract
{
    /**
     * The states this transition can be applied FROM
     *
     * @return array<int, StateContract>
     */
    public function from(): array;

    /**
     * The state this transition leads TO
     *
     * @return StateContract
     */
    public function to(): StateContract;

    /**
     * The domain event class name to produce on success
     *
     * @return class-string<DomainEvent>
     */
    public function eventClass(): string;

    /**
     * Guard: additional runtime conditions beyond "is from state valid"
     * Return null to allow, return a reason string to deny
     *
     * @param mixed $context
     * @return string|null
     */
    public function guard(mixed $context): ?string;
}
