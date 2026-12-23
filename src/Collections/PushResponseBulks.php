<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PushBulkResponse;
use \TypedArray\TypedCollection;

final class PushResponseBulks extends TypedCollection
{
    protected PushBulkResponse $type;
}
