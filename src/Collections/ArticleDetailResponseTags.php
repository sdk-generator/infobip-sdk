<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TagSimpleResponse;
use \TypedArray\TypedCollection;

final class ArticleDetailResponseTags extends TypedCollection
{
    protected TagSimpleResponse $type;
}
