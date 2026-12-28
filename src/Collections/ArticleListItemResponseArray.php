<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ArticleListItemResponse;
use \TypedArray\TypedCollection;

final class ArticleListItemResponseArray extends TypedCollection
{
    protected ArticleListItemResponse $type;
}
