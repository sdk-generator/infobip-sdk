<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LiveChatOutboundTimestampedContent;
use \TypedArray\TypedCollection;

final class LiveChatInboundBundleContentOutboundMessages extends TypedCollection
{
    protected LiveChatOutboundTimestampedContent $type;
}
