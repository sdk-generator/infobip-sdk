<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventTimeslot;
use \TypedArray\TypedCollection;

final class EventTimeslots extends TypedCollection
{
    protected EventTimeslot $type;
}
