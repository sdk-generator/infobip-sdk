<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CreateCatalogItemDto;
use \TypedArray\TypedCollection;

final class AddItemsBody extends TypedCollection
{
    protected CreateCatalogItemDto $type;
}
