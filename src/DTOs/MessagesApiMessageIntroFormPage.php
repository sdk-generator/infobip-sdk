<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageIntroFormPage extends DTO
{
    #[Required]
    public MessagesApiMessageFormPageType $type;

    public string $buttonText;

    public string $imageUrl;

    public string $text;

    public string $title;
}
