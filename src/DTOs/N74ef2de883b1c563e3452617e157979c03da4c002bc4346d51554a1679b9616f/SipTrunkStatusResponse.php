<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616f;

/**
 * SipTrunkStatusResponse
 */
final class SipTrunkStatusResponse extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\Enums\SipTrunkAdminStatusEnum $adminStatus;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'adminStatus' => is_string($value) ? $this->adminStatus = \InfobipSDK\Enums\SipTrunkAdminStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
