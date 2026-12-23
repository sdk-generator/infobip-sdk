<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotInboundMessageType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotVideoNestedInboundMessage extends DTO
{
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotInboundMessageType $type;

    public string $description;

    #[Format('int32')]
    public int $duration;

    public string $fileName;

    #[Format('int32')]
    public int $size;

    public string $thumbnailUrl;

    public string $trackingData;

    public string $url;
}
