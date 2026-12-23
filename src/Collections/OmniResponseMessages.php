<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\OmniResponseDetails;
use \TypedArray\TypedCollection;

final class OmniResponseMessages extends TypedCollection
{
    protected OmniResponseDetails $type;
}
