<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LogPushOutboundContent;
use \TypedArray\TypedCollection;

final class LogResponseLogPushOutboundContentResults extends TypedCollection
{
    protected LogPushOutboundContent $type;
}
