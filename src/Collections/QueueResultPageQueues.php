<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\QueueApiModel;
use \TypedArray\TypedCollection;

final class QueueResultPageQueues extends TypedCollection
{
    protected QueueApiModel $type;
}
