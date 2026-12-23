<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CallLinkConfig;
use \TypedArray\TypedCollection;

final class CallLinkConfigPageResults extends TypedCollection
{
    protected CallLinkConfig $type;
}
