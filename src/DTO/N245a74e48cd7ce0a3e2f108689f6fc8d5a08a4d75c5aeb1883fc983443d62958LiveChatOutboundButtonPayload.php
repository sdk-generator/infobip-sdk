<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatButtonResponsePayloadType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatOutboundButtonPayload extends DTO
{
    #[Required]
    public string $payload;

    #[Required]
    public string $title;

    #[Required]
    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatButtonResponsePayloadType $type;
}
