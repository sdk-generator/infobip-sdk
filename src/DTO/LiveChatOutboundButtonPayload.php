<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatOutboundButtonPayloadType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundButtonPayload extends DTO
{
    #[Required]
    public string $payload;

    #[Required]
    public string $title;

    #[Required]
    public LiveChatOutboundButtonPayloadType $type;
}
