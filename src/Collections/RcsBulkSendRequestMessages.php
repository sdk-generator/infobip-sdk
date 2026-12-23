<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RcsSendRequest;
use \TypedArray\TypedCollection;

final class RcsBulkSendRequestMessages extends TypedCollection
{
    protected RcsSendRequest $type;
}
