<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CatalogItemDto;
use \TypedArray\TypedCollection;

final class CatalogItemDtoArray extends TypedCollection
{
    protected CatalogItemDto $type;
}
