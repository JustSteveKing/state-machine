<?php

namespace JustSteveKing\StateMachine\Exceptions;

use DomainException;
use JustSteveKing\StateMachine\Contracts\StateContract;
use JustSteveKing\StateMachine\Contracts\TransitionContract;

class InvalidTransitionException extends DomainException
{
    public static function notRegistered(
        TransitionContract $transition,
        StateContract $current,
    ): self {
        return new self(sprintf(
            'Transition [%s] is not registered on this state machine. Current state: [%s].',
            $transition::class,
            $current->value(),
        ));
    }

    public static function wrongState(
        TransitionContract $transition,
        StateContract $current,
    ): self {
        $allowed = implode(', ', array_map(
            fn($s) => $s->value(),
            $transition->from(),
        ));

        return new self(sprintf(
            'Cannot apply transition [%s] from state [%s]. Allowed from: [%s].',
            $transition::class,
            $current->value(),
            $allowed,
        ));
    }

    public static function guardFailed(
        TransitionContract $transition,
        string $reason,
    ): self {
        return new self(sprintf(
            'Transition [%s] was blocked by guard: %s',
            $transition::class,
            $reason,
        ));
    }
}
