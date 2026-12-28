<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LiveChatOutboundButtonPayload;
use \TypedArray\TypedCollection;

final class LiveChatOutboundButtonPayloadArray extends TypedCollection
{
    protected LiveChatOutboundButtonPayload $type;
}
