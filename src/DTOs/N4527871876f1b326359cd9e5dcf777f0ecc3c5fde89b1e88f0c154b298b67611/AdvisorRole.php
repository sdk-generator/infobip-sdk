<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611;

/**
 * AdvisorRole
 */
final class AdvisorRole extends \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\Role
{
    public const array REQUIRED_FIELDS = [];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * List of call IDs that can hear (and see) this advisor.
     */
    public \TypedArray\StringArray $advise;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'advise' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->advise = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
