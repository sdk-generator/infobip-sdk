<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatButtonResponsePayloadType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundButtonPayload extends DTO
{
    #[Required]
    public string $payload;

    #[Required]
    public string $title;

    #[Required]
    public LiveChatButtonResponsePayloadType $type;
}
