<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiMoEventFormSelectionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InputPage extends DTO
{
    #[Required]
    public MessagesApiMoEventFormSelectionType $type;

    #[Length(min: 0, max: 200)]
    public string $hintText;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    public InputPageOptions $options;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Length(min: 0, max: 200)]
    public string $subtitle;

    #[Length(min: 0, max: 200)]
    public string $title;
}
