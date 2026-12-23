<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event5;
use \TypedArray\TypedCollection;

final class InstagramEvents extends TypedCollection
{
    protected Event5 $type;
}
