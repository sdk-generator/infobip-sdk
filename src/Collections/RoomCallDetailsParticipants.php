<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ConferenceParticipant;
use \TypedArray\TypedCollection;

final class RoomCallDetailsParticipants extends TypedCollection
{
    protected ConferenceParticipant $type;
}
