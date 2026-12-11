<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a;

/**
 * UpdateCampaignRegistrationRequest
 */
final class UpdateCampaignRegistrationRequest extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'numberKeys' => [
            'minItems' => 0,
            'maxItems' => 5000,
            'uniqueItems' => true,
        ],
        'numbers' => [
            'minItems' => 0,
            'maxItems' => 5000,
            'uniqueItems' => true,
        ],
    ];

    protected const array WRITE_ONLY_FIELDS = [
        'numbers',
    ];

    /**
     * The numberKey(s) of the numbers to use with the campaign. Alternatively, you can use the 'numbers' property to specify the numbers directly, but note that 'numberKeys' property takes precedence if both are specified.  Total limit for Number pooling campaigns is 35000 instead of 49. You can add or remove up to 5000 numbers at a time for Number pooling campaigns.
     * Documentation: #platform-&-connectivity/numbers
     */
    public \InfobipSDK\Collections\StringMinLength1Array $numberKeys {
        set {
            $this->assigning('numberKeys', $value);
            $this->numberKeys = $value;
        }
    }
    /**
     * US 10DLC numbers to use with the campaign. You may only use numbers that are associated with your account inside the Infobip platform. Numbers must be provided in international format including the country prefix, e.g. 14232180111. This property can be used instead of 'numberKeys' to specify the campaign numbers; it is not returned in the API response.  Total limit for Number pooling campaigns is 35000 instead of 49. You can add or remove up to 5000 numbers at a time for Number pooling campaigns.
     * Documentation: #platform-&-connectivity/numbers
     */
    public \TypedArray\StringArray $numbers {
        set {
            $this->assigning('numbers', $value);
            $this->numbers = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'numberKeys' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \InfobipSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->numberKeys = $list : parent::assignMember($name, $value),
            'numbers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->numbers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
