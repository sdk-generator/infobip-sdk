<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicRegion;
use \TypedArray\TypedCollection;

final class GetRegionsResponse200 extends TypedCollection
{
    protected PublicRegion $type;
}
