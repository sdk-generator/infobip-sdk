<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LivechatInboundMessage;
use \TypedArray\TypedCollection;

final class LivechatInboundMessagesResults extends TypedCollection
{
    protected LivechatInboundMessage $type;
}
