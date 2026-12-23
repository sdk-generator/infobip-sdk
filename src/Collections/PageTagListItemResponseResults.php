<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TagListItemResponse;
use \TypedArray\TypedCollection;

final class PageTagListItemResponseResults extends TypedCollection
{
    protected TagListItemResponse $type;
}
