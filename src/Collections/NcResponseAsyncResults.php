<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\NcResponseAsyncDetails;
use \TypedArray\TypedCollection;

final class NcResponseAsyncResults extends TypedCollection
{
    protected NcResponseAsyncDetails $type;
}
