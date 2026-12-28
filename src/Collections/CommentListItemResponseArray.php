<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CommentListItemResponse;
use \TypedArray\TypedCollection;

final class CommentListItemResponseArray extends TypedCollection
{
    protected CommentListItemResponse $type;
}
