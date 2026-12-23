<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundMessageViberInboundMessageContent;
use \TypedArray\TypedCollection;

final class ViberInboundMessagesResults extends TypedCollection
{
    protected InboundMessageViberInboundMessageContent $type;
}
