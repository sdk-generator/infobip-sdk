<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IpDetailResponse;
use \TypedArray\TypedCollection;

final class GetAllIpsPaginatedResponse200Results extends TypedCollection
{
    protected IpDetailResponse $type;
}
