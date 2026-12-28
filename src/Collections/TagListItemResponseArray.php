<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TagListItemResponse;
use \TypedArray\TypedCollection;

final class TagListItemResponseArray extends TypedCollection
{
    protected TagListItemResponse $type;
}
