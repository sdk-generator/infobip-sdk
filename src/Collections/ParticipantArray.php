<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Participant;
use \TypedArray\TypedCollection;

final class ParticipantArray extends TypedCollection
{
    protected Participant $type;
}
