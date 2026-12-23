<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UpdateCatalogValueDto;
use \TypedArray\TypedCollection;

final class PatchItemsBody extends TypedCollection
{
    protected UpdateCatalogValueDto $type;
}
