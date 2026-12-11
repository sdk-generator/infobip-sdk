<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a;

/**
 * Person
 *
 * Person the memory belongs to.
 */
final class Person extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'destinations',
    ];

    protected const array VALIDATION = [
        'destinations' => [
            'uniqueItems' => true,
        ],
    ];

    /**
     * Destinations (phone, email, ...) linked to the person.
     */
    public \TypedArray\StringArray $destinations {
        set {
            $this->assigning('destinations', $value);
            $this->destinations = $value;
        }
    }
    /**
     * Unique identifier of the person, when known.
     * Example: 8712345
     * Format: int64
     */
    public int $personId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'destinations' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->destinations = $list : parent::assignMember($name, $value),
            'personId' => is_int($value) ? $this->personId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
