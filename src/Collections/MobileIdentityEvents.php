<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventWithFormat6;
use \TypedArray\TypedCollection;

final class MobileIdentityEvents extends TypedCollection
{
    protected string|EventWithFormat6 $type;
}
