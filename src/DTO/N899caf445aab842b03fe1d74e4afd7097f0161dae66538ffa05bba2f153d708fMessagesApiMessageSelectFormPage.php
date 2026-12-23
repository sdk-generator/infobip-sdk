<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageSelectFormPageItems;
use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageSelectFormPage extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFormPageType $type;

    #[Items(min: 1)]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageSelectFormPageItems $items;

    public bool $multipleSelection;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Length(min: 1)]
    public string $text;

    public string $title;
}
