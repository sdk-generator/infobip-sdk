<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiTemplateCarouselCard;
use \TypedArray\TypedCollection;

final class MessagesApiTemplateCarouselBodyCards extends TypedCollection
{
    protected MessagesApiTemplateCarouselCard $type;
}
