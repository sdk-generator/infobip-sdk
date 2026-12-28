<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\GenericTemplateElement;
use \TypedArray\TypedCollection;

final class GenericTemplateElementArray extends TypedCollection
{
    protected GenericTemplateElement $type;
}
