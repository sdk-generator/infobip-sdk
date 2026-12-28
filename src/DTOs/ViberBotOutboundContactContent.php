<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ViberBot\Resource1\Logs\Get\Contact;
use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundContactContent extends DTO
{
    public ViberBotOutboundContentType $type;

    #[Required]
    public Contact $contact;

    public ViberBotKeyboard $keyboard;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;
}
