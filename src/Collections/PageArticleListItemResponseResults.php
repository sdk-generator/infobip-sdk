<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ArticleListItemResponse;
use \TypedArray\TypedCollection;

final class PageArticleListItemResponseResults extends TypedCollection
{
    protected ArticleListItemResponse $type;
}
