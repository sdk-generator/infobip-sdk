<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ViberCarouselCard;
use \TypedArray\TypedCollection;

final class ViberOutboundCarouselContentCards extends TypedCollection
{
    protected ViberCarouselCard $type;
}
