<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundImageWithCaptionContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Length(min: 0, max: 3000)]
    public string $caption;

    #[Length(min: 0, max: 2048)]
    public string $url;
}
