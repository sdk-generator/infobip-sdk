<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea;

/**
 * BodyApiData
 *
 * Template body.
 */
final class BodyApiData extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'text',
    ];

    protected const array VALIDATION = [
        'text' => [
            'minLength' => 1,
        ],
    ];

    protected const array WRITE_ONLY_FIELDS = [
        'examples',
    ];

    /**
     * Placeholders examples. The number of examples has to be the same as the number of placeholders. Examples cannot contain placeholders.
     */
    public \InfobipSDK\Collections\StringMinLength1Array $examples;
    /**
     * Plain text or text with placeholders. Placeholders have to be correctly formatted and in the correct order, regardless of other sections. Example: {{1}}, {{2}}, {{3}}...
     */
    public string $text {
        set {
            $this->assigning('text', $value);
            $this->text = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'examples' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \InfobipSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->examples = $list : parent::assignMember($name, $value),
            'text' => is_string($value) ? $this->text = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
