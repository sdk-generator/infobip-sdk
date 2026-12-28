<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageCarouselCard;
use \TypedArray\TypedCollection;

final class MessagesApiMessageCarouselCardArray extends TypedCollection
{
    protected MessagesApiMessageCarouselCard $type;
}
