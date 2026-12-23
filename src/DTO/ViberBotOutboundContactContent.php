<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundContactContent extends DTO
{
    public ViberBotOutboundContentType $type;

    public Contact3 $contact;

    public ViberBotKeyboard $keyboard;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;
}
