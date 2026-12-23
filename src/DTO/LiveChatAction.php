<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatButtonResponsePayloadType;
use \SDKRuntime\Models\DTO;

final class LiveChatAction extends DTO
{
    public string $payload;

    public string $title;

    public LiveChatButtonResponsePayloadType $type;
}
