<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea;

/**
 * TemplateStatusPushEventChange
 */
final class TemplateStatusPushEventChange extends \InfobipSDK\DTOs\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea\TemplatePushEventChange
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \InfobipSDK\Enums\Status\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaEnum $newStatus;
    public \InfobipSDK\Enums\ReasonEnum $reason;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newStatus' => is_string($value) ? $this->newStatus = \InfobipSDK\Enums\Status\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaEnum::from($value) : parent::assignMember($name, $value),
            'reason' => is_string($value) ? $this->reason = \InfobipSDK\Enums\ReasonEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
