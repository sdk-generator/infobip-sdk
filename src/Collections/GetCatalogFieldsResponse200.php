<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CatalogFieldDto;
use \TypedArray\TypedCollection;

final class GetCatalogFieldsResponse200 extends TypedCollection
{
    protected CatalogFieldDto $type;
}
