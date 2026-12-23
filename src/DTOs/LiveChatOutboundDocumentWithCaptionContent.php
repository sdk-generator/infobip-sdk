<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundDocumentWithCaptionContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Length(min: 0, max: 240)]
    public string $caption;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 2048)]
    public string $url;
}
