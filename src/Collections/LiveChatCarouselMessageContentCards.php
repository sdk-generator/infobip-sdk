<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LiveChatCarouselCard;
use \TypedArray\TypedCollection;

final class LiveChatCarouselMessageContentCards extends TypedCollection
{
    protected LiveChatCarouselCard $type;
}
