<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LivechatInboundMessage;
use \TypedArray\TypedCollection;

final class LivechatInboundMessageArray extends TypedCollection
{
    protected LivechatInboundMessage $type;
}
