<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatOutboundButtonContentButtonPayloads;
use \InfobipSDK\Enums\N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatOutboundButtonContent extends DTO
{
    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatOutboundContentType $type;

    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatOutboundButtonContentButtonPayloads $buttonPayloads;

    public string $text;

    #[Length(min: 0, max: 800)]
    public string $url;
}
