<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallLinkConfig;
use \TypedArray\TypedCollection;

final class CallLinkConfigArray extends TypedCollection
{
    protected CallLinkConfig $type;
}
