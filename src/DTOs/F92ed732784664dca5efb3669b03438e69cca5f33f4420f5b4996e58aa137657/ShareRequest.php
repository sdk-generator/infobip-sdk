<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657;

/**
 * ShareRequest
 * Example: {"accounts":["7CB64E2791F1A14E5BFEBED41A70F08D"]}
 */
final class ShareRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'accounts',
    ];

    /**
     * List of sub account identifiers. Identifiers are account keys.
     */
    public \TypedArray\StringArray $accounts;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accounts' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->accounts = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
