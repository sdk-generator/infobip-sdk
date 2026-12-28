<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SecurityResponse;
use \TypedArray\TypedCollection;

final class SecurityResponseArray extends TypedCollection
{
    protected SecurityResponse $type;
}
