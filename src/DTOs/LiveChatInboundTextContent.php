<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatInboundTextContent extends DTO
{
    public LiveChatInboundContentType $type;

    #[Required, Length(min: 1, max: 4096)]
    public string $text;
}
