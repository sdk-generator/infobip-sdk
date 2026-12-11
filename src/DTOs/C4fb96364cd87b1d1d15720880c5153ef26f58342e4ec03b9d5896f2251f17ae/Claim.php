<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae;

/**
 * Claim
 *
 * Claim object containing the optional hint used by Android to suggest the right SIM in dual-SIM devices.
 */
final class Claim extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'values' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'format' => 'int32',
                ],
            ],
        ],
    ];

    /**
     * Name of the hint parameter
     * Example: ["android_carrier_hint"]
     */
    public \TypedArray\StringArray $path;
    /**
     * Value of the hint parameter
     * Example: [1234]
     */
    public \TypedArray\IntegerArray $values {
        set {
            $this->assigning('values', $value);
            $this->values = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'path' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->path = $list : parent::assignMember($name, $value),
            'values' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->values = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
