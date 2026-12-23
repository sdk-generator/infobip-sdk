<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundStickerContent extends DTO
{
    public ViberBotOutboundContentType $type;

    public ViberBotKeyboard $keyboard;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;

    public int $stickerId;
}
