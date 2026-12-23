<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormElementDtoOptions, StringMap
};
use \InfobipSDK\Enums\N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ComponentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormElementDto extends DTO
{
    public StringMap $additionalConfiguration;

    public string $checkboxText;

    #[Required]
    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ComponentType $component;

    public string $fieldId;

    public bool $isHidden;

    public bool $isRequired;

    public string $label;

    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormElementDtoOptions $options;

    public string $personField;

    public string $placeholder;

    public string $textContent;

    public StringMap $validationMessages;

    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ValidationRules $validationRules;
}
