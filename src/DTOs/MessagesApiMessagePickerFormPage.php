<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageFormPickerPageItemArray;
use \InfobipSDK\Enums\MessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessagePickerFormPage extends DTO
{
    #[Required]
    public MessagesApiMessageFormPageType $type;

    #[Required, Length(min: 1)]
    public MessagesApiMessageFormPickerPageItemArray $items;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Required, Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Format('int32'), Range(min: 0)]
    public int $selectedItemIndex;

    public bool $submitForm;

    public string $subtext;

    #[Required, Length(min: 1)]
    public string $text;

    public string $title;
}
