<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\LiveChatOutboundCarouselContent;

use \InfobipSDK\DTOs\LiveChatOutboundCarouselContent\CardContent;
use \TypedArray\TypedCollection;

final class CardContentArray extends TypedCollection
{
    protected CardContent $type;
}
