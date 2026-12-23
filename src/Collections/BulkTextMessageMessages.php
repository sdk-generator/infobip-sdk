<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ViberTextMessage;
use \TypedArray\TypedCollection;

final class BulkTextMessageMessages extends TypedCollection
{
    protected ViberTextMessage $type;
}
