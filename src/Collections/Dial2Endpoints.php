<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CallEndpoint;
use \TypedArray\TypedCollection;

final class Dial2Endpoints extends TypedCollection
{
    protected CallEndpoint $type;
}
