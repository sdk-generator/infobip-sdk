<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundMessageZaloInboundContent;
use \TypedArray\TypedCollection;

final class ZaloInboundResponseResults extends TypedCollection
{
    protected InboundMessageZaloInboundContent $type;
}
