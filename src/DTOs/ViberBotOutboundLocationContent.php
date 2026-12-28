<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundLocationContent extends DTO
{
    public ViberBotOutboundContentType $type;

    public ViberBotKeyboard $keyboard;

    #[Required]
    public ViberBotOpenMapLocation $location;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;
}
