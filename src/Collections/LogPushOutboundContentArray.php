<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LogPushOutboundContent;
use \TypedArray\TypedCollection;

final class LogPushOutboundContentArray extends TypedCollection
{
    protected LogPushOutboundContent $type;
}
