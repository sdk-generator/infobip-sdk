<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CatalogRecordListItemResponse;
use \TypedArray\TypedCollection;

final class CatalogRecordListItemResponseArray extends TypedCollection
{
    protected CatalogRecordListItemResponse $type;
}
