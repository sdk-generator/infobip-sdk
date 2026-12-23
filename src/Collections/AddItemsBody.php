<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateCatalogItemDto;
use \TypedArray\TypedCollection;

final class AddItemsBody extends TypedCollection
{
    protected CreateCatalogItemDto $type;
}
