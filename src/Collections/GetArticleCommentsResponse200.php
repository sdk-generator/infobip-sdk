<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CommentListItemResponse;
use \TypedArray\TypedCollection;

final class GetArticleCommentsResponse200 extends TypedCollection
{
    protected CommentListItemResponse $type;
}
