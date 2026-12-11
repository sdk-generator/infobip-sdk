<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698ab;

/**
 * FieldApiResponse
 */
final class FieldApiResponse extends \SDKGenerator\Runtime\DTO
{
    public string $createdAt;
    /**
     * Field id.
     */
    public string $id;
    public bool $isDefault;
    /**
     * Is field enabled
     */
    public bool $isEnabled;
    /**
     * List of available operators based on field type.
     */
    public \InfobipSDK\Collections\FieldOperatorApiResponseEnumArray $operators;
    /**
     * List of available options.
     */
    public \TypedArray\StringArray $options;
    /**
     * Regular expression. Valid only for REGEX field type.
     */
    public string $regex;
    /**
     * Field title.
     */
    public string $title;
    public \InfobipSDK\Enums\FieldTypeApiModelEnum $type;
    public string $updatedAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isDefault' => is_bool($value) ? $this->isDefault = $value : parent::assignMember($name, $value),
            'isEnabled' => is_bool($value) ? $this->isEnabled = $value : parent::assignMember($name, $value),
            'options' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->options = $list : parent::assignMember($name, $value),
            'regex' => is_string($value) ? $this->regex = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \InfobipSDK\Enums\FieldTypeApiModelEnum::from($value) : parent::assignMember($name, $value),
            'updatedAt' => is_string($value) ? $this->updatedAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
