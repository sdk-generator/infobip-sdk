<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{MessagesApiMessageBodyType, MessagesApiMessageImageFormat, MessagesApiMessageImageRatio};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageImageBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Pattern('(http|https|viber)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 1000)]
    public string $imageAction;

    public MessagesApiMessageImageFormat $imageFormat;

    public MessagesApiMessageImageRatio $ratio;

    public string $text;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
