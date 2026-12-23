<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CatalogFieldDto;
use \TypedArray\TypedCollection;

final class CreateCatalogFieldsResponse200 extends TypedCollection
{
    protected CatalogFieldDto $type;
}
