<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CatalogFieldDto;
use \TypedArray\TypedCollection;

final class GetCatalogFieldsResponse200 extends TypedCollection
{
    protected CatalogFieldDto $type;
}
