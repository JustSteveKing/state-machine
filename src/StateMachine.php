<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine;

use Illuminate\Support\Collection;
use JustSteveKing\StateMachine\Contracts\StateMachineContract;
use JustSteveKing\StateMachine\Contracts\TransitionContract;
use JustSteveKing\StateMachine\Events\DomainEvent;
use JustSteveKing\StateMachine\Exceptions\InvalidTransitionException;

class StateMachine
{
    public function __construct(
        private readonly StateMachineContract $machine,
    ) {}

    /**
     * Attempt a transition. Returns a domain event on success.
     * Throws InvalidTransitionException on failure.
     */
    public function transition(
        TransitionContract $transition,
        mixed $context = null,
    ): DomainEvent {

        $current = $this->machine->currentState();

        // 1. Is this transition registered on this machine?
        if (! $this->isRegistered($transition)) {
            throw InvalidTransitionException::notRegistered($transition, $current);
        }

        // 2. Is the current state in the transition's allowed "from" states?
        $validFrom = new Collection($transition->from())
            ->contains(fn($state) => $state->value() === $current->value());

        if (! $validFrom) {
            throw InvalidTransitionException::wrongState($transition, $current);
        }

        // 3. Run the guard
        $denial = $transition->guard($context);

        if ($denial !== null) {
            throw InvalidTransitionException::guardFailed($transition, $denial);
        }

        // 4. Produce the domain event
        $eventClass = $transition->eventClass();

        return new $eventClass(
            from: $current,
            to: $transition->to(),
            context: $context,
        );
    }

    private function isRegistered(TransitionContract $transition): bool
    {
        return new Collection($this->machine->transitions())->contains(fn($t) => $t::class === $transition::class);
    }
}
