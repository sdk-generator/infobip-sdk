<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TemplateResult;
use \TypedArray\TypedCollection;

final class ModifiedTemplateResponseResults extends TypedCollection
{
    protected TemplateResult $type;
}
