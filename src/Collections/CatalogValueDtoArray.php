<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CatalogValueDto;
use \TypedArray\TypedCollection;

final class CatalogValueDtoArray extends TypedCollection
{
    protected CatalogValueDto $type;
}
