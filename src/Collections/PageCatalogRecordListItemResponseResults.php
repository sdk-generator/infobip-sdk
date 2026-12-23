<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CatalogRecordListItemResponse;
use \TypedArray\TypedCollection;

final class PageCatalogRecordListItemResponseResults extends TypedCollection
{
    protected CatalogRecordListItemResponse $type;
}
