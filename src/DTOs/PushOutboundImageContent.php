<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PushOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PushOutboundImageContent extends DTO
{
    #[Required]
    public PushOutboundContentType $type;

    #[Required, Length(min: 1, max: 4000)]
    public string $text;

    #[Length(min: 0, max: 50)]
    public string $title;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $url;
}
