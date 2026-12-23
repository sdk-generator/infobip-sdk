<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\QuickReplyMediaCarouselCard;
use \TypedArray\TypedCollection;

final class QuickReplyMediaCarouselActionCards extends TypedCollection
{
    protected QuickReplyMediaCarouselCard $type;
}
