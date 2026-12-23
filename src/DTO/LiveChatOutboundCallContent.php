<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundCallContent extends DTO
{
    public LiveChatOutboundContentType $type;
}
