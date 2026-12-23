<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiMessageButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageReplyButton extends DTO
{
    #[Required]
    public MessagesApiMessageButtonType $type;

    public string $postbackData;

    #[Length(min: 1)]
    public string $text;
}
