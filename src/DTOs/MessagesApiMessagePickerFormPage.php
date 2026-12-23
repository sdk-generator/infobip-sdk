<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessagePickerFormPageItems;
use \InfobipSDK\Enums\MessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\{Format, Items, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessagePickerFormPage extends DTO
{
    #[Required]
    public MessagesApiMessageFormPageType $type;

    #[Items(min: 1)]
    public MessagesApiMessagePickerFormPageItems $items;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Format('int32'), Range(min: 0)]
    public int $selectedItemIndex;

    public bool $submitForm;

    public string $subtext;

    #[Length(min: 1)]
    public string $text;

    public string $title;
}
