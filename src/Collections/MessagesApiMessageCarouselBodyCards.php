<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageCarouselCard;
use \TypedArray\TypedCollection;

final class MessagesApiMessageCarouselBodyCards extends TypedCollection
{
    protected MessagesApiMessageCarouselCard $type;
}
