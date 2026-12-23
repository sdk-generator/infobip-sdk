<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundMessageType;
use \SDKRuntime\Models\DTO;

final class ViberBotStickerNestedInboundMessage extends DTO
{
    public ViberBotInboundMessageType $type;

    public string $id;

    public string $trackingData;

    public string $url;
}
