<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event13;
use \TypedArray\TypedCollection;

final class RegistrationEvents extends TypedCollection
{
    protected Event13 $type;
}
