<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980;

/**
 * EnableWhatsAppVoiceRequest
 */
final class EnableWhatsAppVoiceRequest extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\Enums\CallIconVisibilityEnum $callIconVisibility;
    public \InfobipSDK\Enums\RouteStatusEnum $callbackPermissionStatus;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'callIconVisibility' => is_string($value) ? $this->callIconVisibility = \InfobipSDK\Enums\CallIconVisibilityEnum::from($value) : parent::assignMember($name, $value),
            'callbackPermissionStatus' => is_string($value) ? $this->callbackPermissionStatus = \InfobipSDK\Enums\RouteStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
