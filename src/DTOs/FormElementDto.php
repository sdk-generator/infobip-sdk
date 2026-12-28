<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{FormElementOptionDtoArray, StringMap};
use \InfobipSDK\Enums\Forms\Resource1\Forms\Get\ComponentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormElementDto extends DTO
{
    public StringMap $additionalConfiguration;

    public string $checkboxText;

    #[Required]
    public ComponentType $component;

    public string $fieldId;

    public bool $isHidden;

    public bool $isRequired;

    public string $label;

    public FormElementOptionDtoArray $options;

    public string $personField;

    public string $placeholder;

    public string $textContent;

    public StringMap $validationMessages;

    public ValidationRules $validationRules;
}
