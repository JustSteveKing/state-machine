<?php

declare(strict_types=1);

namespace JustSteveKing\StateMachine\Tests;

use DateTimeImmutable;
use JustSteveKing\StateMachine\Exceptions\InvalidTransitionException;
use JustSteveKing\StateMachine\StateMachine;
use JustSteveKing\StateMachine\Tests\Fixtures\Events\PostPublishedEvent;
use JustSteveKing\StateMachine\Tests\Fixtures\Machines\ContentStateMachine;
use JustSteveKing\StateMachine\Tests\Fixtures\States\ArchivedState;
use JustSteveKing\StateMachine\Tests\Fixtures\States\DraftState;
use JustSteveKing\StateMachine\Tests\Fixtures\Transitions\AlternatePublishTransition;
use JustSteveKing\StateMachine\Tests\Fixtures\Transitions\ArchiveTransition;
use JustSteveKing\StateMachine\Tests\Fixtures\Transitions\PublishTransition;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(StateMachine::class)]
final class StateMachineTest extends TestCase
{
    #[Test]
    public function it_returns_a_domain_event_when_transition_is_valid(): void
    {
        $transition = new PublishTransition();
        $machine = new StateMachine(new ContentStateMachine(
            currentState: new DraftState(),
            transitions: [$transition],
        ));

        $context = [
            'can_publish' => true,
            'actor' => 'steve',
        ];

        $event = $machine->transition($transition, $context);

        self::assertInstanceOf(PostPublishedEvent::class, $event);
        self::assertSame('draft', $event->from->value());
        self::assertSame('published', $event->to->value());
        self::assertSame($context, $event->context);
        self::assertInstanceOf(DateTimeImmutable::class, $event->occurredAt);
    }

    #[Test]
    public function it_throws_when_transition_is_not_registered(): void
    {
        $machine = new StateMachine(new ContentStateMachine(
            currentState: new DraftState(),
            transitions: [new ArchiveTransition()],
        ));

        $this->expectException(InvalidTransitionException::class);
        $this->expectExceptionMessage('is not registered on this state machine');

        $machine->transition(new PublishTransition());
    }

    #[Test]
    public function it_throws_when_current_state_is_not_in_transition_from_states(): void
    {
        $transition = new PublishTransition();
        $machine = new StateMachine(new ContentStateMachine(
            currentState: new ArchivedState(),
            transitions: [$transition],
        ));

        $this->expectException(InvalidTransitionException::class);
        $this->expectExceptionMessage('Cannot apply transition');

        $machine->transition($transition);
    }

    #[Test]
    public function it_throws_when_guard_blocks_transition(): void
    {
        $transition = new PublishTransition();
        $machine = new StateMachine(new ContentStateMachine(
            currentState: new DraftState(),
            transitions: [$transition],
        ));

        $this->expectException(InvalidTransitionException::class);
        $this->expectExceptionMessage('blocked by guard: context missing can_publish=true');

        $machine->transition($transition, ['can_publish' => false]);
    }

    #[Test]
    public function it_captures_the_not_registered_exception_message(): void
    {
        $machine = new StateMachine(new ContentStateMachine(
            currentState: new DraftState(),
            transitions: [new ArchiveTransition()],
        ));

        try {
            $machine->transition(new PublishTransition());
            self::fail('Expected InvalidTransitionException was not thrown.');
        } catch (InvalidTransitionException $exception) {
            self::assertSame(
                sprintf(
                    'Transition [%s] is not registered on this state machine. Current state: [draft].',
                    PublishTransition::class,
                ),
                $exception->getMessage(),
            );
        }
    }

    #[Test]
    public function it_captures_the_wrong_state_exception_message(): void
    {
        $transition = new PublishTransition();
        $machine = new StateMachine(new ContentStateMachine(
            currentState: new ArchivedState(),
            transitions: [$transition],
        ));

        try {
            $machine->transition($transition);
            self::fail('Expected InvalidTransitionException was not thrown.');
        } catch (InvalidTransitionException $exception) {
            self::assertSame(
                sprintf(
                    'Cannot apply transition [%s] from state [archived]. Allowed from: [draft].',
                    PublishTransition::class,
                ),
                $exception->getMessage(),
            );
        }
    }

    #[Test]
    #[DataProvider('invalidPublishContexts')]
    public function it_throws_for_unhappy_publish_contexts(mixed $context): void
    {
        $transition = new PublishTransition();
        $machine = new StateMachine(new ContentStateMachine(
            currentState: new DraftState(),
            transitions: [$transition],
        ));

        try {
            $machine->transition($transition, $context);
            self::fail('Expected InvalidTransitionException was not thrown.');
        } catch (InvalidTransitionException $exception) {
            self::assertSame(
                sprintf(
                    'Transition [%s] was blocked by guard: context missing can_publish=true',
                    PublishTransition::class,
                ),
                $exception->getMessage(),
            );
        }
    }

    #[Test]
    public function it_allows_a_different_instance_when_the_registered_class_matches(): void
    {
        $registered = new PublishTransition();
        $attempted = new PublishTransition();

        $machine = new StateMachine(new ContentStateMachine(
            currentState: new DraftState(),
            transitions: [$registered],
        ));

        $event = $machine->transition($attempted, ['can_publish' => true]);

        self::assertInstanceOf(PostPublishedEvent::class, $event);
        self::assertSame('draft', $event->from->value());
        self::assertSame('published', $event->to->value());
    }

    #[Test]
    public function it_rejects_a_transition_with_same_behavior_but_different_class(): void
    {
        $machine = new StateMachine(new ContentStateMachine(
            currentState: new DraftState(),
            transitions: [new PublishTransition()],
        ));

        try {
            $machine->transition(new AlternatePublishTransition(), ['can_publish' => true]);
            self::fail('Expected InvalidTransitionException was not thrown.');
        } catch (InvalidTransitionException $exception) {
            self::assertSame(
                sprintf(
                    'Transition [%s] is not registered on this state machine. Current state: [draft].',
                    AlternatePublishTransition::class,
                ),
                $exception->getMessage(),
            );
        }
    }

    /**
     * @return array<string, array{0:mixed}>
     */
    public static function invalidPublishContexts(): array
    {
        return [
            'null context' => [null],
            'string context' => ['invalid'],
            'empty array' => [[]],
            'false can_publish' => [['can_publish' => false]],
            'truthy but not true can_publish' => [['can_publish' => 1]],
        ];
    }
}
