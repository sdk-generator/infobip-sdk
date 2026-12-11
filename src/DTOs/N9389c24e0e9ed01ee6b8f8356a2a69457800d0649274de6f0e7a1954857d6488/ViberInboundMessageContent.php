<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488;

/**
 * ViberInboundMessageContent
 *
 * Message content.
 */
final class ViberInboundMessageContent extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \InfobipSDK\Enums\Type\N450b8e1c5aa2576ea4225d97920eb07c6a588176f5f842cc401b6c579419dc38Enum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \InfobipSDK\Enums\Type\N450b8e1c5aa2576ea4225d97920eb07c6a588176f5f842cc401b6c579419dc38Enum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
