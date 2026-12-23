<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TemplateCardContent;
use \TypedArray\TypedCollection;

final class TemplateCarouselContentCards extends TypedCollection
{
    protected TemplateCardContent $type;
}
