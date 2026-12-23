<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BulkInfo;
use \TypedArray\TypedCollection;

final class BulkScheduleResponseBulks extends TypedCollection
{
    protected BulkInfo $type;
}
