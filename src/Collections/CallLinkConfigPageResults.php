<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallLinkConfig;
use \TypedArray\TypedCollection;

final class CallLinkConfigPageResults extends TypedCollection
{
    protected CallLinkConfig $type;
}
