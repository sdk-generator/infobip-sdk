<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatMessageContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatAudioMessageContent extends DTO
{
    public LiveChatMessageContentType $type;

    public string $url;
}
