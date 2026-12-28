<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ForwardingInfo;
use \TypedArray\TypedCollection;

final class ForwardingInfoArray extends TypedCollection
{
    protected ForwardingInfo $type;
}
