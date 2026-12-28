<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageReplyButton extends DTO
{
    #[Required]
    public MessagesApiMessageButtonType $type;

    public string $postbackData;

    #[Required, Length(min: 1)]
    public string $text;
}
