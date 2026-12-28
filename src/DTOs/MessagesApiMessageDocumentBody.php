<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageDocumentBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    public string $filename;

    public string $text;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
