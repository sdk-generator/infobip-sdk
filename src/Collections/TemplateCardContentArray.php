<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateCardContent;
use \TypedArray\TypedCollection;

final class TemplateCardContentArray extends TypedCollection
{
    protected TemplateCardContent $type;
}
