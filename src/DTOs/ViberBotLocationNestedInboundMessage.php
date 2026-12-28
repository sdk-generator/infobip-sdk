<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveViberBotApiIncomingMessages\Post\Location;
use \InfobipSDK\Enums\ViberBotInboundMessageType;
use \SDKRuntime\Models\DTO;

final class ViberBotLocationNestedInboundMessage extends DTO
{
    public ViberBotInboundMessageType $type;

    public Location $location;

    public string $trackingData;
}
