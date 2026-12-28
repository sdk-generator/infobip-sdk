<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateProperty;
use \TypedArray\TypedCollection;

final class TemplatePropertyArray extends TypedCollection
{
    protected TemplateProperty $type;
}
