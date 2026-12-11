<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a;

/**
 * BrandStatus
 */
final class BrandStatus extends \SDKGenerator\Runtime\DTO
{
    /**
     * The status of brand authentication applicable for TENDLC_PUBLIC_COMPANY brand type.
     * Example: "PENDING"
     */
    public \InfobipSDK\Enums\BrandAuthenticationStatusEnum $brandAuthenticationStatus;
    /**
     * The status of the brand as determined by the registrar.
     * Example: "UNVERIFIED"
     */
    public \InfobipSDK\Enums\BrandIdentityStatusEnum $brandIdentityStatus;
    public \InfobipSDK\Enums\BrandRegistrarEnum $registrar;
    /**
     * The reason for brand registration rejection.
     * Example: "Invalid country code."
     */
    public string $rejectionReason;
    public \InfobipSDK\Enums\BrandRegistrationStatusPublicEnum $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'brandAuthenticationStatus' => is_string($value) ? $this->brandAuthenticationStatus = \InfobipSDK\Enums\BrandAuthenticationStatusEnum::from($value) : parent::assignMember($name, $value),
            'brandIdentityStatus' => is_string($value) ? $this->brandIdentityStatus = \InfobipSDK\Enums\BrandIdentityStatusEnum::from($value) : parent::assignMember($name, $value),
            'registrar' => is_string($value) ? $this->registrar = \InfobipSDK\Enums\BrandRegistrarEnum::from($value) : parent::assignMember($name, $value),
            'rejectionReason' => is_string($value) ? $this->rejectionReason = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \InfobipSDK\Enums\BrandRegistrationStatusPublicEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
