<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421c;

/**
 * TrustedNumbersResponse
 *
 * Phone numbers that were added to or removed from the trusted phone numbers list.
 * Example: {"phoneNumbers":["385991234567","385991234568"]}
 */
final class TrustedNumbersResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'phoneNumbers',
    ];

    /**
     * Phone numbers from the request, in international format without the leading plus sign.
     * Example: ["385991234567","385991234568"]
     */
    public \TypedArray\StringArray $phoneNumbers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'phoneNumbers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->phoneNumbers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
