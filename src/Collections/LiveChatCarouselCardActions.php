<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LiveChatAction;
use \TypedArray\TypedCollection;

final class LiveChatCarouselCardActions extends TypedCollection
{
    protected LiveChatAction $type;
}
