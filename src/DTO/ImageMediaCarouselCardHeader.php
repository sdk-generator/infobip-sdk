<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiTemplateCarouselCardHeaderType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ImageMediaCarouselCardHeader extends DTO
{
    #[Required]
    public MessagesApiTemplateCarouselCardHeaderType $type;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 2048)]
    public string $url;
}
