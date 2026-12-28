<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageViberBotInboundContent;
use \TypedArray\TypedCollection;

final class InboundMessageViberBotInboundContentArray extends TypedCollection
{
    protected InboundMessageViberBotInboundContent $type;
}
