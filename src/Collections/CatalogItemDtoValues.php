<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CatalogValueDto;
use \TypedArray\TypedCollection;

final class CatalogItemDtoValues extends TypedCollection
{
    protected CatalogValueDto $type;
}
