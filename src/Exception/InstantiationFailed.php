<?php

declare(strict_types=1);

namespace Neos\Schematic\Exception;

use Neos\JsonSchema\Validation\Issues;

/**
 * Thrown by {@see InstantiationResult::valueOrThrow()} when the input did not satisfy the class's own schema.
 *
 * A named constructor is the one place a value object's invariant is enforced, so it *throws* — there is no
 * instance to hand back, and a caller writing `Slug::fromString($value)` wants that to be the end of it.
 *
 * The result {@see Schematic::instantiate()} returns covers the other case: a whole payload arriving from outside,
 * where every issue in it is wanted at once rather than the first one as an exception.
 *
 * Thrown from inside another class's constructor, it is reported by {@see Schematic::instantiate()} as an issue of
 * that class's input. It is an `\InvalidArgumentException` because that is what it reports: an argument that is not
 * a valid value.
 */
final class InstantiationFailed extends \InvalidArgumentException
{
    private function __construct(
        string $message,
        public readonly Issues $issues,
    ) {
        parent::__construct($message, 1783600401);
    }

    /**
     * @param class-string $className
     */
    public static function forClass(string $className, Issues $issues): self
    {
        return new self(sprintf('Cannot build "%s": %s', $className, $issues), $issues);
    }
}
