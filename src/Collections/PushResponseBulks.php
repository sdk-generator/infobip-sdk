<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PushBulkResponse;
use \TypedArray\TypedCollection;

final class PushResponseBulks extends TypedCollection
{
    protected PushBulkResponse $type;
}
