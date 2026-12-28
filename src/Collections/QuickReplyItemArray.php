<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\QuickReplyItem;
use \TypedArray\TypedCollection;

final class QuickReplyItemArray extends TypedCollection
{
    protected QuickReplyItem $type;
}
