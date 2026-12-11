<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf;

/**
 * NUMBER_PURCHASE
 */
final class NumberResourceOrderRequestApiDoc extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'capabilities',
        'countryCode',
        'numberType',
        'type',
    ];

    protected const array VALIDATION = [
        'additionalContactEmails' => [
            'minItems' => 0,
            'maxItems' => 3,
        ],
        'quantity' => [
            'minimum' => 1,
            'maximum' => 49,
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Email addresses that would be contacted by Infobip support team for any request related matter.
     */
    public \TypedArray\StringArray $additionalContactEmails {
        set {
            $this->assigning('additionalContactEmails', $value);
            $this->additionalContactEmails = $value;
        }
    }
    /**
     * Capabilities of the numbers.
     */
    public \InfobipSDK\Collections\ResourceNumberCapabilityEnumArray $capabilities;
    public \InfobipSDK\Enums\NumberOfferClientTypeEnum $clientType;
    /**
     * Country code in two-letter ISO standard.
     */
    public string $countryCode;
    public \InfobipSDK\Enums\ResourceNumberTypeEnum $numberType;
    public \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\Platform $platform;
    /**
     * Amount of numbers. Maximum per order by country: KR - 4.
     * Format: int32
     */
    public int $quantity {
        set {
            $this->assigning('quantity', $value);
            $this->quantity = $value;
        }
    }
    /**
     * List of requirements for the resource.
     */
    public \InfobipSDK\Collections\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\FilledRequirementArray $requirements;
    /**
     * Type of resource.
     */
    public \InfobipSDK\Enums\Type\NumberRequirementSpecsRequestApiDocEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additionalContactEmails' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->additionalContactEmails = $list : parent::assignMember($name, $value),
            'clientType' => is_string($value) ? $this->clientType = \InfobipSDK\Enums\NumberOfferClientTypeEnum::from($value) : parent::assignMember($name, $value),
            'countryCode' => is_string($value) ? $this->countryCode = $value : parent::assignMember($name, $value),
            'numberType' => is_string($value) ? $this->numberType = \InfobipSDK\Enums\ResourceNumberTypeEnum::from($value) : parent::assignMember($name, $value),
            'platform' => $value instanceof \stdClass ? $this->platform = new \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\Platform($value) : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'requirements' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->requirements = new \InfobipSDK\Collections\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\FilledRequirementArray(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\FilledRequirement::class)) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \InfobipSDK\Enums\Type\NumberRequirementSpecsRequestApiDocEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
