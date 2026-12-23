<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatMessageContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatVideoMessageContent extends DTO
{
    public LiveChatMessageContentType $type;

    public string $caption;

    public string $url;
}
