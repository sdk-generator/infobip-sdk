<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePickerFormPageItems;
use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\{Format, Items, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePickerFormPage extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFormPageType $type;

    #[Items(min: 1)]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePickerFormPageItems $items;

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
