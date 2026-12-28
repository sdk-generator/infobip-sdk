<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatOutboundButtonPayloadArray;
use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundButtonContent extends DTO
{
    public LiveChatOutboundContentType $type;

    public LiveChatOutboundButtonPayloadArray $buttonPayloads;

    #[Required]
    public string $text;

    #[Length(min: 0, max: 800)]
    public string $url;
}
