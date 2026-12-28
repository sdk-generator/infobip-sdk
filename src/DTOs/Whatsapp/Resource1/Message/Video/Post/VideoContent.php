<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Whatsapp\Resource1\Message\Video\Post;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class VideoContent extends DTO
{
    #[Length(min: 0, max: 3000)]
    public string $caption;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $mediaUrl;
}
