<?php

declare(strict_types=1);

namespace Neos\Schematic\Tests\Fixtures;

use Neos\JsonSchema\ProvidesSchema;
use Neos\JsonSchema\Schema;
use Neos\JsonSchema\StringSchema;
use Neos\JsonSchema\Validation\ValidationFailedException;

/**
 * A value object whose constructor rejects input its schema accepts: the rule it enforces is one the schema cannot
 * express. How it rejects is chosen by the value, so one fixture covers every way of doing so.
 */
final readonly class Picky implements ProvidesSchema
{
    public function __construct(public string $value)
    {
        match ($value) {
            'rejected' => throw ValidationFailedException::because('Rejected by a rule the schema cannot express'),
            // a named constructor of another class, failing on input derived from this one
            'nested' => Slug::fromString('Not A Slug'),
            'invalid-argument' => throw new \InvalidArgumentException('Not a rejection Schematic was told about', 1783600601),
            default => null,
        };
    }

    public static function schema(): Schema
    {
        static $schema = null;
        return $schema ??= StringSchema::create(minLength: 1);
    }
}
