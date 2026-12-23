<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SubItemListElement;
use \TypedArray\TypedCollection;

final class ItemListTemplateWideList extends TypedCollection
{
    protected SubItemListElement $type;
}
