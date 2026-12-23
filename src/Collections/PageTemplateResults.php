<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Template;
use \TypedArray\TypedCollection;

final class PageTemplateResults extends TypedCollection
{
    protected Template $type;
}
