<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ViberTextMessage;
use \TypedArray\TypedCollection;

final class BulkTextMessageMessages extends TypedCollection
{
    protected ViberTextMessage $type;
}
