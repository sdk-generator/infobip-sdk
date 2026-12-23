<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\PickerPageItems;
use \InfobipSDK\Enums\MessagesApiMoEventFormSelectionType;
use \SDKRuntime\Attributes\{Format, Items, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class PickerPage extends DTO
{
    #[Required]
    public MessagesApiMoEventFormSelectionType $type;

    #[Items(min: 1)]
    public PickerPageItems $items;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Length(min: 0, max: 200)]
    public string $pickerTitle;

    #[Format('int32'), Range(min: 0)]
    public int $selectedItemIndex;

    public bool $submitForm;

    #[Length(min: 0, max: 200)]
    public string $subtitle;

    #[Length(min: 0, max: 200)]
    public string $title;
}
