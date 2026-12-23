<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageViberBotInboundContent;
use \TypedArray\TypedCollection;

final class ViberBotInboundResponseResults extends TypedCollection
{
    protected InboundMessageViberBotInboundContent $type;
}
