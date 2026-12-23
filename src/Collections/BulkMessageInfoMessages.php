<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SingleMessageInfo;
use \TypedArray\TypedCollection;

final class BulkMessageInfoMessages extends TypedCollection
{
    protected SingleMessageInfo $type;
}
