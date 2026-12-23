<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IpPoolDetailResponse;
use \TypedArray\TypedCollection;

final class GetIpPoolsResponse200 extends TypedCollection
{
    protected IpPoolDetailResponse $type;
}
