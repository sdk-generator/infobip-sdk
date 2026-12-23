<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\IpPoolResponse;
use \TypedArray\TypedCollection;

final class IpDetailResponsePools extends TypedCollection
{
    protected IpPoolResponse $type;
}
