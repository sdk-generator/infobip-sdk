<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatInboundContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatInboundCallContent extends DTO
{
    public LiveChatInboundContentType $type;
}
