<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EventTimeslot;
use \TypedArray\TypedCollection;

final class EventTimeslots extends TypedCollection
{
    protected EventTimeslot $type;
}
