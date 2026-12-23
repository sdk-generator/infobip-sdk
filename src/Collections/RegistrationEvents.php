<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event14;
use \TypedArray\TypedCollection;

final class RegistrationEvents extends TypedCollection
{
    protected Event14 $type;
}
