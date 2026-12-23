<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateBody;
use \TypedArray\TypedCollection;

final class ViberTemplateResponseBody extends TypedCollection
{
    protected TemplateBody $type;
}
