<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BulkCallRequest;
use \TypedArray\TypedCollection;

final class BulkItemCallRequests extends TypedCollection
{
    protected BulkCallRequest $type;
}
