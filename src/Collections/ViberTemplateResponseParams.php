<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateParam;
use \TypedArray\TypedCollection;

final class ViberTemplateResponseParams extends TypedCollection
{
    protected TemplateParam $type;
}
