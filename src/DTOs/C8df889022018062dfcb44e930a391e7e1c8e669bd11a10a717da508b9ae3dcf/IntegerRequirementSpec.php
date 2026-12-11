<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf;

/**
 * IntegerRequirementSpec
 */
final class IntegerRequirementSpec extends \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\RequirementSpec
{
    public const array REQUIRED_FIELDS = [];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \InfobipSDK\Enums\Category\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfEnum $category;
    /**
     * Description of the requirement.
     */
    public string $description;
    /**
     * Key of the requirement.
     */
    public string $key;
    /**
     * Flag that indicates if multiple values can be provided.
     */
    public bool $multipleValuesSupported;
    /**
     * Name of the requirement.
     */
    public string $name;
    /**
     * List of options for the requirement.
     */
    public \TypedArray\StringArray $options;
    /**
     * Flag that indicates if the requirement is required.
     */
    public bool $required;
    public \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\IntegerRequirementValidation $validation;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'category' => is_string($value) ? $this->category = \InfobipSDK\Enums\Category\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfEnum::from($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'multipleValuesSupported' => is_bool($value) ? $this->multipleValuesSupported = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'options' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->options = $list : parent::assignMember($name, $value),
            'required' => is_bool($value) ? $this->required = $value : parent::assignMember($name, $value),
            'validation' => $value instanceof \stdClass ? $this->validation = new \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\IntegerRequirementValidation($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
