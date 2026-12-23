<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloOutboundContentType;
use \SDKRuntime\Attributes\{Format, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ZaloOutboundGifContent extends DTO
{
    #[Required]
    public ZaloOutboundContentType $type;

    #[Length(min: 0, max: 2000)]
    public string $caption;

    #[Format('int32')]
    public int $height;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $url;

    #[Format('int32')]
    public int $width;
}
