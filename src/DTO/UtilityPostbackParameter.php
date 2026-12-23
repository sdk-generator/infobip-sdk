<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatButtonResponsePayloadType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UtilityPostbackParameter extends DTO
{
    #[Required]
    public LiveChatButtonResponsePayloadType $type;

    #[Length(min: 0, max: 4000)]
    public string $payload;
}
