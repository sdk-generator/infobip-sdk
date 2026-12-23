<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundAudioContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Length(min: 0, max: 2000)]
    public string $url;
}
