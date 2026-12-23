<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AddFlowParticipantResult;
use \TypedArray\TypedCollection;

final class FlowParticipantsReportResponseParticipants extends TypedCollection
{
    protected AddFlowParticipantResult $type;
}
