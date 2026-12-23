<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventWithFormat8;
use \TypedArray\TypedCollection;

final class SMSEvents extends TypedCollection
{
    protected string|EventWithFormat8 $type;
}
