<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatOutboundButtonContentButtonPayloads;
use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundButtonContent extends DTO
{
    public LiveChatOutboundContentType $type;

    public LiveChatOutboundButtonContentButtonPayloads $buttonPayloads;

    public string $text;

    #[Length(min: 0, max: 800)]
    public string $url;
}
