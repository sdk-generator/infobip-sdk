<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FlowDataResponse;
use \TypedArray\TypedCollection;

final class FlowDataResponseArray extends TypedCollection
{
    protected FlowDataResponse $type;
}
