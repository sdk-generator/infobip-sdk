<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateBody;
use \TypedArray\TypedCollection;

final class TemplateBodyArray extends TypedCollection
{
    protected TemplateBody $type;
}
