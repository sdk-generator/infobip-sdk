<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateCatalogValueDto;
use \TypedArray\TypedCollection;

final class CreateCatalogValueDtoArray extends TypedCollection
{
    protected CreateCatalogValueDto $type;
}
