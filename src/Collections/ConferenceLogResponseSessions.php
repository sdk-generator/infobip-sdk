<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ParticipantSession;
use \TypedArray\TypedCollection;

final class ConferenceLogResponseSessions extends TypedCollection
{
    protected ParticipantSession $type;
}
