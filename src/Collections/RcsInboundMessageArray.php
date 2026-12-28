<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsInboundMessage;
use \TypedArray\TypedCollection;

final class RcsInboundMessageArray extends TypedCollection
{
    protected RcsInboundMessage $type;
}
