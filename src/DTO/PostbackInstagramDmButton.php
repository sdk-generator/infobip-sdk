<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatButtonResponsePayloadType;
use \SDKRuntime\Models\DTO;

final class PostbackInstagramDmButton extends DTO
{
    public LiveChatButtonResponsePayloadType $type;

    public string $postback;

    public string $title;
}
