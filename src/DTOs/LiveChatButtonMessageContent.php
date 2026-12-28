<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatActionArray;
use \InfobipSDK\Enums\LiveChatMessageContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatButtonMessageContent extends DTO
{
    public LiveChatMessageContentType $type;

    public LiveChatActionArray $buttons;

    public string $text;

    public string $url;
}
