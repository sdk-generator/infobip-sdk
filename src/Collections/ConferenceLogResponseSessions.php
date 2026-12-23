<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ParticipantSession;
use \TypedArray\TypedCollection;

final class ConferenceLogResponseSessions extends TypedCollection
{
    protected ParticipantSession $type;
}
