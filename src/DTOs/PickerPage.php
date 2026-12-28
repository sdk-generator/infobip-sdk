<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PickerPageItemArray;
use \InfobipSDK\Enums\FormPageType;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class PickerPage extends DTO
{
    #[Required]
    public FormPageType $type;

    #[Required, Length(min: 1)]
    public PickerPageItemArray $items;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Required, Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Length(min: 0, max: 200)]
    public string $pickerTitle;

    #[Format('int32'), Range(min: 0)]
    public int $selectedItemIndex;

    public bool $submitForm;

    #[Required, Length(min: 0, max: 200)]
    public string $subtitle;

    #[Length(min: 0, max: 200)]
    public string $title;
}
