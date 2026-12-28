<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BulkCall;
use \TypedArray\TypedCollection;

final class BulkCallArray extends TypedCollection
{
    protected BulkCall $type;
}
