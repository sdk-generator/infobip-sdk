<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CatalogItemDto;
use \TypedArray\TypedCollection;

final class AddItemsResponse200 extends TypedCollection
{
    protected CatalogItemDto $type;
}
