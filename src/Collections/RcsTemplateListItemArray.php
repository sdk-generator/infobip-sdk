<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsTemplateListItem;
use \TypedArray\TypedCollection;

final class RcsTemplateListItemArray extends TypedCollection
{
    protected RcsTemplateListItem $type;
}
