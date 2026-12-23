<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SubItemListElement;
use \TypedArray\TypedCollection;

final class ItemListTemplateWideList extends TypedCollection
{
    protected SubItemListElement $type;
}
