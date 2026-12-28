<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LineQuickReplyItem;
use \TypedArray\TypedCollection;

final class LineQuickReplyItemArray extends TypedCollection
{
    protected LineQuickReplyItem $type;
}
