<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageTikTokInboundContent;
use \TypedArray\TypedCollection;

final class TikTokInboundMessageResults extends TypedCollection
{
    protected InboundMessageTikTokInboundContent $type;
}
