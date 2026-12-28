<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{MessagesApiMessageButtonType, MessagesApiOpenUrlButtonOpenIn};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOpenUrlButton extends DTO
{
    #[Required]
    public MessagesApiMessageButtonType $type;

    public MessagesApiOpenUrlButtonOpenIn $openIn;

    public string $postbackData;

    #[Required, Length(min: 1)]
    public string $text;

    #[Required, Pattern('(http|https|viber)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $url;
}
