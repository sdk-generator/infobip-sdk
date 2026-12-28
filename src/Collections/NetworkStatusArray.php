<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NetworkStatus;
use \TypedArray\TypedCollection;

final class NetworkStatusArray extends TypedCollection
{
    protected NetworkStatus $type;
}
