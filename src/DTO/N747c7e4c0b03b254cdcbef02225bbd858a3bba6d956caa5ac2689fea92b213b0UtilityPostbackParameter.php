<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatButtonResponsePayloadType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityPostbackParameter extends DTO
{
    #[Required]
    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatButtonResponsePayloadType $type;

    #[Length(min: 0, max: 4000)]
    public string $payload;
}
