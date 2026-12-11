<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62;

/**
 * RcsOutboundCardContent
 */
final class RcsOutboundCardContent extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'alignment',
        'content',
        'orientation',
        'type',
    ];

    protected const array VALIDATION = [
        'suggestions' => [
            'minItems' => 0,
            'maxItems' => 11,
        ],
    ];

    public \InfobipSDK\Enums\MessagesApiMessageCardOptionsAlignmentEnum $alignment;
    public \InfobipSDK\DTOs\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62\CardContent $content;
    public \InfobipSDK\Enums\MessagesApiMessageCardOptionsOrientationEnum $orientation;
    /**
     * List of suggestions.
     */
    public \InfobipSDK\Collections\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62\SuggestionArray $suggestions {
        set {
            $this->assigning('suggestions', $value);
            $this->suggestions = $value;
        }
    }
    public \InfobipSDK\Enums\RcsOutboundMessageContentTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'alignment' => is_string($value) ? $this->alignment = \InfobipSDK\Enums\MessagesApiMessageCardOptionsAlignmentEnum::from($value) : parent::assignMember($name, $value),
            'content' => $value instanceof \stdClass ? $this->content = new \InfobipSDK\DTOs\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62\CardContent($value) : parent::assignMember($name, $value),
            'orientation' => is_string($value) ? $this->orientation = \InfobipSDK\Enums\MessagesApiMessageCardOptionsOrientationEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \InfobipSDK\Enums\RcsOutboundMessageContentTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
