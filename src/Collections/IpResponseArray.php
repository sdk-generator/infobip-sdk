<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IpResponse;
use \TypedArray\TypedCollection;

final class IpResponseArray extends TypedCollection
{
    protected IpResponse $type;
}
