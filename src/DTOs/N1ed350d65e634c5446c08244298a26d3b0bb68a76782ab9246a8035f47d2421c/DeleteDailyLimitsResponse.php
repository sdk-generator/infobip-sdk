<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421c;

/**
 * DeleteDailyLimitsResponse
 *
 * Response containing the country codes for which daily limits were deleted.
 * Example: {"deletedCountryCodes":["US","GB"]}
 */
final class DeleteDailyLimitsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'deletedCountryCodes',
    ];

    /**
     * Country codes for which daily limits were deleted.
     * Example: ["US","GB"]
     */
    public \TypedArray\StringArray $deletedCountryCodes;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deletedCountryCodes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->deletedCountryCodes = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
