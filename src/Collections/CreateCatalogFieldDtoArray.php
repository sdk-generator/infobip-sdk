<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateCatalogFieldDto;
use \TypedArray\TypedCollection;

final class CreateCatalogFieldDtoArray extends TypedCollection
{
    protected CreateCatalogFieldDto $type;
}
