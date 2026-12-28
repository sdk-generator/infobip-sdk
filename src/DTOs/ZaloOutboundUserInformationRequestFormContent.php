<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ZaloOutboundUserInformationRequestFormContent extends DTO
{
    #[Required]
    public ZaloOutboundContentType $type;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $imageUrl;

    #[Required, Length(min: 0, max: 500)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
