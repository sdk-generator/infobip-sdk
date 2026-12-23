<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LineQuickReplyItem;
use \TypedArray\TypedCollection;

final class LineQuickReplyItems extends TypedCollection
{
    protected LineQuickReplyItem $type;
}
