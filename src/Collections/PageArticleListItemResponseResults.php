<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ArticleListItemResponse;
use \TypedArray\TypedCollection;

final class PageArticleListItemResponseResults extends TypedCollection
{
    protected ArticleListItemResponse $type;
}
