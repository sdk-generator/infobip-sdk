<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BulkCallRequest;
use \TypedArray\TypedCollection;

final class BulkItemCallRequests extends TypedCollection
{
    protected BulkCallRequest $type;
}
