<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\IbResourcesResponse;

use \stdClass;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected stdClass $type;
}
