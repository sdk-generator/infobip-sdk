<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913;

/**
 * CountryProviders
 *
 * The list of the results for this page.
 */
final class CountryProviders extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'countryCode',
        'providers',
    ];

    protected const array VALIDATION = [
        'providers' => [
            'uniqueItems' => true,
        ],
    ];

    /**
     * Country code in two-letter ISO 3166-1 alpha 2 standard. If set, only providers available in the specified country will be returned.
     */
    public string $countryCode;
    /**
     * Name of the provider.
     */
    public \TypedArray\StringArray $providers {
        set {
            $this->assigning('providers', $value);
            $this->providers = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countryCode' => is_string($value) ? $this->countryCode = $value : parent::assignMember($name, $value),
            'providers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->providers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
