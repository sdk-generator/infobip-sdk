<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FlowParticipant;
use \TypedArray\TypedCollection;

final class AddFlowParticipantsRequestParticipants extends TypedCollection
{
    protected FlowParticipant $type;
}
