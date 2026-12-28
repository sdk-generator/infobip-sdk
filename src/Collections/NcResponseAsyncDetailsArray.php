<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NcResponseAsyncDetails;
use \TypedArray\TypedCollection;

final class NcResponseAsyncDetailsArray extends TypedCollection
{
    protected NcResponseAsyncDetails $type;
}
