<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageDatePickerFormPage extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFormPageType $type;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageDatePickerFormPageOptions $options;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Length(min: 1)]
    public string $text;

    public string $title;
}
