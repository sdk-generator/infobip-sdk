<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CatalogValueDto;
use \TypedArray\TypedCollection;

final class PatchItemResponse200 extends TypedCollection
{
    protected CatalogValueDto $type;
}
