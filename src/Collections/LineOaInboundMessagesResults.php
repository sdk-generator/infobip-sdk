<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundMessageLineOaInboundContent;
use \TypedArray\TypedCollection;

final class LineOaInboundMessagesResults extends TypedCollection
{
    protected InboundMessageLineOaInboundContent $type;
}
