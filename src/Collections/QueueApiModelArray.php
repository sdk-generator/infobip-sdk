<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\QueueApiModel;
use \TypedArray\TypedCollection;

final class QueueApiModelArray extends TypedCollection
{
    protected QueueApiModel $type;
}
