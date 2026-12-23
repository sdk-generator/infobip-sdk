<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FlowParticipant;
use \TypedArray\TypedCollection;

final class AddFlowParticipantsRequestParticipants extends TypedCollection
{
    protected FlowParticipant $type;
}
