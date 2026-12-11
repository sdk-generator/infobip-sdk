<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a;

/**
 * Repeat While
 *
 * Repeat-While action is a control flow statement that repeatedly executes a block of code, as long as the boolean condition in the while field is true. Comparison is done using equal (==) or not equal (!=) operators. Make sure not to provide a condition that causes an infinite loop.
 */
final class RepeatWhile extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'repeat',
        'while',
    ];

    /**
     * Array of actions to execute.
     */
    public \InfobipSDK\Collections\OnDetectingArray $repeat;
    /**
     * The expression to evaluate.
     */
    public string $while;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'while' => is_string($value) ? $this->while = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
