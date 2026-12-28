<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LiveChatOutboundTimestampedContent;
use \TypedArray\TypedCollection;

final class LiveChatOutboundTimestampedContentArray extends TypedCollection
{
    protected LiveChatOutboundTimestampedContent $type;
}
