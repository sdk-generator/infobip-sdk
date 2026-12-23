<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMessageTimePickerTimeslot;
use \TypedArray\TypedCollection;

final class MessagesApiMessageTimePickerEventTimeslots extends TypedCollection
{
    protected MessagesApiMessageTimePickerTimeslot $type;
}
