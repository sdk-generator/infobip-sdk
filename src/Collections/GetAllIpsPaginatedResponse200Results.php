<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\IpDetailResponse;
use \TypedArray\TypedCollection;

final class GetAllIpsPaginatedResponse200Results extends TypedCollection
{
    protected IpDetailResponse $type;
}
