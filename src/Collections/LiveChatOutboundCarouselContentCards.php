<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CardContent;
use \TypedArray\TypedCollection;

final class LiveChatOutboundCarouselContentCards extends TypedCollection
{
    protected CardContent $type;
}
