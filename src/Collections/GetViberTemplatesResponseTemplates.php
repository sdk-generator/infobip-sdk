<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ViberTemplateResponseNoDates;
use \TypedArray\TypedCollection;

final class GetViberTemplatesResponseTemplates extends TypedCollection
{
    protected ViberTemplateResponseNoDates $type;
}
