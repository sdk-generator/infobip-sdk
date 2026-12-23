<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\IpDetailResponse;
use \TypedArray\TypedCollection;

final class GetAllIpsResponse200 extends TypedCollection
{
    protected IpDetailResponse $type;
}
