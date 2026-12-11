<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf;

/**
 * RCS_SENDER_LAUNCH
 */
final class RcsRequirementSpecsRequestApiDoc extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'countryCode',
        'trafficOrigin',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Country code in two-letter ISO standard.
     */
    public string $countryCode;
    /**
     * List of carrier names excluded from the sender launch.
     */
    public \TypedArray\StringArray $excludedCarriers;
    public \InfobipSDK\Enums\NumberOfferClientTypeEnum $trafficOrigin;
    /**
     * Type of resource.
     */
    public \InfobipSDK\Enums\Type\RcsRequirementSpecsRequestApiDocEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countryCode' => is_string($value) ? $this->countryCode = $value : parent::assignMember($name, $value),
            'excludedCarriers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->excludedCarriers = $list : parent::assignMember($name, $value),
            'trafficOrigin' => is_string($value) ? $this->trafficOrigin = \InfobipSDK\Enums\NumberOfferClientTypeEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \InfobipSDK\Enums\Type\RcsRequirementSpecsRequestApiDocEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
