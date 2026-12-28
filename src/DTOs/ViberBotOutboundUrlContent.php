<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundUrlContent extends DTO
{
    public ViberBotOutboundContentType $type;

    public ViberBotKeyboard $keyboard;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;

    #[Required, Length(min: 0, max: 2000)]
    public string $url;
}
