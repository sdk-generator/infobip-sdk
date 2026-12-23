<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ImageCarouselColumn;
use \TypedArray\TypedCollection;

final class ImageCarouselLineTemplatePayloadColumns extends TypedCollection
{
    protected ImageCarouselColumn $type;
}
