<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CategoryItemResponse;
use \TypedArray\TypedCollection;

final class PageCategoryItemResponseResults extends TypedCollection
{
    protected CategoryItemResponse $type;
}
