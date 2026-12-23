<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SingleMessageInfo;
use \TypedArray\TypedCollection;

final class BulkMessageInfoMessages extends TypedCollection
{
    protected SingleMessageInfo $type;
}
