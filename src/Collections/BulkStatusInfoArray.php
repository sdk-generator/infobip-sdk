<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BulkStatusInfo;
use \TypedArray\TypedCollection;

final class BulkStatusInfoArray extends TypedCollection
{
    protected BulkStatusInfo $type;
}
