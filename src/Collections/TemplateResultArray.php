<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateResult;
use \TypedArray\TypedCollection;

final class TemplateResultArray extends TypedCollection
{
    protected TemplateResult $type;
}
