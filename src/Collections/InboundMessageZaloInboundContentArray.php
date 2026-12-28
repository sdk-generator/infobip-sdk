<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageZaloInboundContent;
use \TypedArray\TypedCollection;

final class InboundMessageZaloInboundContentArray extends TypedCollection
{
    protected InboundMessageZaloInboundContent $type;
}
