<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AppleMfbOutboundAuthRequestContent;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Required, Length(min: 1)]
    public string $identifier;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $imageUrl;
}
