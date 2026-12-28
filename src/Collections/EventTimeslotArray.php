<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventTimeslot;
use \TypedArray\TypedCollection;

final class EventTimeslotArray extends TypedCollection
{
    protected EventTimeslot $type;
}
