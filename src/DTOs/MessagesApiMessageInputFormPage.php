<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageInputFormPage extends DTO
{
    #[Required]
    public MessagesApiMessageFormPageType $type;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    public MessagesApiMessageInputFormPageOptions $options;

    #[Required, Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Required, Length(min: 1)]
    public string $text;

    public string $title;
}
