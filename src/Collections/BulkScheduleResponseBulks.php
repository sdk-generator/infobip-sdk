<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BulkInfo;
use \TypedArray\TypedCollection;

final class BulkScheduleResponseBulks extends TypedCollection
{
    protected BulkInfo $type;
}
