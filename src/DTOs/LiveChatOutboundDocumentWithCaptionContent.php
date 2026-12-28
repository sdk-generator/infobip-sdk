<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundDocumentWithCaptionContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Length(min: 0, max: 240)]
    public string $caption;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 2048)]
    public string $url;
}
