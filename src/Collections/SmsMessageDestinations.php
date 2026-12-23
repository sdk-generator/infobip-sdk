<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Destination5;
use \TypedArray\TypedCollection;

final class SmsMessageDestinations extends TypedCollection
{
    protected Destination5 $type;
}
