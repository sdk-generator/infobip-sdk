<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicWhatsAppCarouselCard;
use \TypedArray\TypedCollection;

final class WhatsAppCarouselMessageContentCards extends TypedCollection
{
    protected PublicWhatsAppCarouselCard $type;
}
