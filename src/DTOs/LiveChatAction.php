<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatActionType;
use \SDKRuntime\Models\DTO;

final class LiveChatAction extends DTO
{
    public string $payload;

    public string $title;

    public LiveChatActionType $type;
}
