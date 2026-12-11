<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913;

/**
 * RcsTemplateProvidersResponse
 */
final class RcsTemplateProvidersResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'providers',
    ];

    protected const array VALIDATION = [
        'providers' => [
            'uniqueItems' => true,
        ],
    ];

    /**
     * List of available template providers.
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
            'providers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->providers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
