<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ZaloOutboundImageContent extends DTO
{
    #[Required]
    public ZaloOutboundContentType $type;

    #[Required, Length(min: 0, max: 2000)]
    public string $caption;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $url;
}
