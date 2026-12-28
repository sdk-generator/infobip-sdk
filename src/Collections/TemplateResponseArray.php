<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateResponse;
use \TypedArray\TypedCollection;

final class TemplateResponseArray extends TypedCollection
{
    protected TemplateResponse $type;
}
