<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TemplateBody;
use \TypedArray\TypedCollection;

final class ViberTemplateResponseBody extends TypedCollection
{
    protected TemplateBody $type;
}
