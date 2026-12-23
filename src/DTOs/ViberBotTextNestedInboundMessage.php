<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundMessageType;
use \SDKRuntime\Models\DTO;

final class ViberBotTextNestedInboundMessage extends DTO
{
    public ViberBotInboundMessageType $type;

    public string $text;

    public string $trackingData;
}
