<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ConferenceParticipant;
use \TypedArray\TypedCollection;

final class ConferenceParticipantArray extends TypedCollection
{
    protected ConferenceParticipant $type;
}
