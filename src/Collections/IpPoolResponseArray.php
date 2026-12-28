<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IpPoolResponse;
use \TypedArray\TypedCollection;

final class IpPoolResponseArray extends TypedCollection
{
    protected IpPoolResponse $type;
}
