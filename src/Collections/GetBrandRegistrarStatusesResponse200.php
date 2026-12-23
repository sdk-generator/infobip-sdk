<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BrandStatus;
use \TypedArray\TypedCollection;

final class GetBrandRegistrarStatusesResponse200 extends TypedCollection
{
    protected BrandStatus $type;
}
