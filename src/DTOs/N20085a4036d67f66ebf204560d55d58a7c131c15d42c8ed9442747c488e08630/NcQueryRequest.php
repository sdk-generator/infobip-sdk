<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630;

/**
 * NcQueryRequest
 */
final class NcQueryRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'to',
    ];

    protected const array VALIDATION = [
        'to' => [
            'minItems' => 1,
            'maxItems' => 1000,
        ],
    ];

    /**
     * Array of phone numbers to look up. Numbers must be in international format (Example: `41793026727`). Numbers longer than 256 characters in the request will be clipped during processing. The clipped numbers will be included in the response, reports, and logs.
     */
    public \InfobipSDK\Collections\StringMinLength1Array $to {
        set {
            $this->assigning('to', $value);
            $this->to = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'to' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \InfobipSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->to = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
