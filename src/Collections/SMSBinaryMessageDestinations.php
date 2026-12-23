<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Destination4;
use \TypedArray\TypedCollection;

final class SMSBinaryMessageDestinations extends TypedCollection
{
    protected Destination4 $type;
}
