<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913;

/**
 * RcsRegisterTemplateRequest
 */
final class RcsRegisterTemplateRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'providers',
    ];

    protected const array VALIDATION = [
        'providers' => [
            'minItems' => 1,
            'uniqueItems' => true,
        ],
    ];

    /**
     * List of providers with which the template should be registered. For list of available providers please check [Get RCS template providers](#channels/rcs/rcs-service-management/rcs-template-management/rcs-template-providers) endpoint. Please note that only supported providers with which template has not been registered yet should be used.
     * Example: ["INDIA_VI"]
     */
    public \InfobipSDK\Collections\StringMinLength1Array $providers {
        set {
            $this->assigning('providers', $value);
            $this->providers = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'providers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \InfobipSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->providers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
