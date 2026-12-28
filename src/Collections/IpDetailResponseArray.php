<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IpDetailResponse;
use \TypedArray\TypedCollection;

final class IpDetailResponseArray extends TypedCollection
{
    protected IpDetailResponse $type;
}
