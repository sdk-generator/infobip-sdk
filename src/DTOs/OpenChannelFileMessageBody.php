<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OpenChannelMessageBodyType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class OpenChannelFileMessageBody extends DTO
{
    public OpenChannelMessageBodyType $type;

    public string $filename;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $url;
}
