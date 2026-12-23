<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundMessageType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ViberBotVideoNestedInboundMessage extends DTO
{
    public ViberBotInboundMessageType $type;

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
