<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageTimePickerTimeslot;
use \TypedArray\TypedCollection;

final class MessagesApiMessageTimePickerEventTimeslots extends TypedCollection
{
    protected MessagesApiMessageTimePickerTimeslot $type;
}
