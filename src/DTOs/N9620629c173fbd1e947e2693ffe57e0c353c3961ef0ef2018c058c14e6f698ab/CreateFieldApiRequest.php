<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698ab;

/**
 * CreateFieldApiRequest
 */
final class CreateFieldApiRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'title',
        'type',
    ];

    protected const array VALIDATION = [
        'title' => [
            'minLength' => 0,
            'maxLength' => 100,
        ],
    ];

    /**
     * Is field enabled.
     */
    public bool $isEnabled;
    /**
     * Available field options. Applicable only for DROPDOWN type.
     */
    public \TypedArray\StringArray $options;
    /**
     * Regular expression. Applicable only for REGEX type.
     */
    public string $regex;
    /**
     * Field title.
     */
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public \InfobipSDK\Enums\FieldTypeApiModelEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isEnabled' => is_bool($value) ? $this->isEnabled = $value : parent::assignMember($name, $value),
            'options' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->options = $list : parent::assignMember($name, $value),
            'regex' => is_string($value) ? $this->regex = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \InfobipSDK\Enums\FieldTypeApiModelEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
