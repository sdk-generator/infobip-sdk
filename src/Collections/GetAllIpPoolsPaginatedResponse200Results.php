<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IpPoolDetailResponse;
use \TypedArray\TypedCollection;

final class GetAllIpPoolsPaginatedResponse200Results extends TypedCollection
{
    protected IpPoolDetailResponse $type;
}
