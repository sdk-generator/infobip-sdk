<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CreateCatalogValueDto;
use \TypedArray\TypedCollection;

final class CreateCatalogItemDtoValues extends TypedCollection
{
    protected CreateCatalogValueDto $type;
}
