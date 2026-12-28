<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MediaCarouselCardHeaderType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class VideoMediaCarouselCardHeader extends DTO
{
    #[Required]
    public MediaCarouselCardHeaderType $type;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 2048)]
    public string $url;
}
