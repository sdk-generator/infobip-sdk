<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\OmniResponseDetails;
use \TypedArray\TypedCollection;

final class OmniResponseDetailsArray extends TypedCollection
{
    protected OmniResponseDetails $type;
}
