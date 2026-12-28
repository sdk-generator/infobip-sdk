<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatInboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatInboundDocumentContent extends DTO
{
    public LiveChatInboundContentType $type;

    #[Length(min: 0, max: 3000)]
    public string $caption;

    #[Length(min: 0, max: 255)]
    public string $fileName;

    public string $id;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 2000)]
    public string $url;
}
