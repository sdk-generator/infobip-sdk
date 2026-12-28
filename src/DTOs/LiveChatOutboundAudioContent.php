<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundAudioContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Required, Length(min: 0, max: 2000)]
    public string $url;
}
