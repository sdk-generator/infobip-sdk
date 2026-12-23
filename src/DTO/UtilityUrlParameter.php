<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatButtonResponsePayloadType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UtilityUrlParameter extends DTO
{
    #[Required]
    public LiveChatButtonResponsePayloadType $type;

    #[Length(min: 0, max: 2048)]
    public string $url;
}
