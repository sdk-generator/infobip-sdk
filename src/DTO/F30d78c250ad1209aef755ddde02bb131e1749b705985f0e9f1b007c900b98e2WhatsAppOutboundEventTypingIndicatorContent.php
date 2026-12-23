<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbInboundEventContentType;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppOutboundEventTypingIndicatorContent extends DTO
{
    public string $messageId;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbInboundEventContentType $type;
}
