<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EventWithFormat4;
use \TypedArray\TypedCollection;

final class FacebookEvents extends TypedCollection
{
    protected string|EventWithFormat4 $type;
}
