<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ArticleVersionDetailResponse;
use \TypedArray\TypedCollection;

final class ArticleVersionDetailResponseArray extends TypedCollection
{
    protected ArticleVersionDetailResponse $type;
}
