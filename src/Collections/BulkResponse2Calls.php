<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BulkCall;
use \TypedArray\TypedCollection;

final class BulkResponse2Calls extends TypedCollection
{
    protected BulkCall $type;
}
