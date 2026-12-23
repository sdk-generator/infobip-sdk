<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundMessageType;
use \SDKRuntime\Models\DTO;

final class ViberBotContactNestedInboundMessage extends DTO
{
    public ViberBotInboundMessageType $type;

    public ViberBotContact $contact;

    public string $text;

    public string $trackingData;
}
