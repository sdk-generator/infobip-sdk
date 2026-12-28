<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FormPageType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DatePickerPage extends DTO
{
    #[Required]
    public FormPageType $type;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    public DatePickerPageOptions $options;

    #[Required, Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Required, Length(min: 0, max: 200)]
    public string $subtitle;

    #[Length(min: 0, max: 200)]
    public string $title;
}
