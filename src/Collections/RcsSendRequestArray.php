<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsSendRequest;
use \TypedArray\TypedCollection;

final class RcsSendRequestArray extends TypedCollection
{
    protected RcsSendRequest $type;
}
