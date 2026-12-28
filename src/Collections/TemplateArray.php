<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Template;
use \TypedArray\TypedCollection;

final class TemplateArray extends TypedCollection
{
    protected Template $type;
}
