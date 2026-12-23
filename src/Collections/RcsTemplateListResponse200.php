<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsTemplateListItem;
use \TypedArray\TypedCollection;

final class RcsTemplateListResponse200 extends TypedCollection
{
    protected RcsTemplateListItem $type;
}
