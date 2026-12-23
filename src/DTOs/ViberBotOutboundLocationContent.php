<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundLocationContent extends DTO
{
    public ViberBotOutboundContentType $type;

    public ViberBotKeyboard $keyboard;

    public ViberBotOpenMapLocation $location;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;
}
