<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageLineOaInboundContent;
use \TypedArray\TypedCollection;

final class InboundMessageLineOaInboundContentArray extends TypedCollection
{
    protected InboundMessageLineOaInboundContent $type;
}
