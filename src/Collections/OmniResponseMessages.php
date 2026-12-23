<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\OmniResponseDetails;
use \TypedArray\TypedCollection;

final class OmniResponseMessages extends TypedCollection
{
    protected OmniResponseDetails $type;
}
