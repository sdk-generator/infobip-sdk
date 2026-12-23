<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RcsInboundMessage;
use \TypedArray\TypedCollection;

final class RcsInboundMessagesResults extends TypedCollection
{
    protected RcsInboundMessage $type;
}
