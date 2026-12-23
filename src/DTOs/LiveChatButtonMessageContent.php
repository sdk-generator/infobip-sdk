<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatButtonMessageContentButtons;
use \InfobipSDK\Enums\LiveChatMessageContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatButtonMessageContent extends DTO
{
    public LiveChatMessageContentType $type;

    public LiveChatButtonMessageContentButtons $buttons;

    public string $text;

    public string $url;
}
