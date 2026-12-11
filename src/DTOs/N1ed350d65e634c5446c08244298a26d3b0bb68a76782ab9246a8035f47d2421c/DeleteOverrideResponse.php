<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421c;

/**
 * DeleteOverrideResponse
 *
 * Response containing the country codes of the deleted overrides.
 */
final class DeleteOverrideResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'deletedCountryCodes',
    ];

    /**
     * ISO alpha-2 country codes of the overrides that were deleted.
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
