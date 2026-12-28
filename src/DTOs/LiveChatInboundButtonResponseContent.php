<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{LiveChatButtonResponsePayloadType, LiveChatInboundContentType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatInboundButtonResponseContent extends DTO
{
    public LiveChatInboundContentType $type;

    public string $payload;

    #[Required]
    public LiveChatButtonResponsePayloadType $payloadType;

    #[Required, Length(min: 1)]
    public string $text;
}
