<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessagePushko;
use \TypedArray\TypedCollection;

final class WhatsAppInboundMessagesResults extends TypedCollection
{
    protected InboundMessagePushko $type;
}
