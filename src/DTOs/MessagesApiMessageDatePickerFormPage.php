<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageDatePickerFormPage extends DTO
{
    #[Required]
    public MessagesApiMessageFormPageType $type;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    public MessagesApiMessageDatePickerFormPageOptions $options;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Length(min: 1)]
    public string $text;

    public string $title;
}
