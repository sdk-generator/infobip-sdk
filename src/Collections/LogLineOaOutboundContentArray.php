<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LogLineOaOutboundContent;
use \TypedArray\TypedCollection;

final class LogLineOaOutboundContentArray extends TypedCollection
{
    protected LogLineOaOutboundContent $type;
}
