<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ResourceOrderStatus;
use \TypedArray\TypedCollection;

final class GetResourceRequestsQueryStatus extends TypedCollection
{
    protected ResourceOrderStatus $type;
}
