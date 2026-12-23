<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LiveChatCarouselCard;
use \TypedArray\TypedCollection;

final class LiveChatCarouselMessageContentCards extends TypedCollection
{
    protected LiveChatCarouselCard $type;
}
