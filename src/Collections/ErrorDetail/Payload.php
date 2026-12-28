<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ErrorDetail;

use \stdClass;
use \TypedArray\TypedMap;

final class Payload extends TypedMap
{
    protected stdClass $type;
}
