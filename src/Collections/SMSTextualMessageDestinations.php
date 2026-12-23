<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Destination4;
use \TypedArray\TypedCollection;

final class SMSTextualMessageDestinations extends TypedCollection
{
    protected Destination4 $type;
}
