<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NcResponseDetails;
use \TypedArray\TypedCollection;

final class NcResponseResults extends TypedCollection
{
    protected NcResponseDetails $type;
}
