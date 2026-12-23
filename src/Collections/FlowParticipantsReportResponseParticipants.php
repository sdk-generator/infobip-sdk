<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\AddFlowParticipantResult;
use \TypedArray\TypedCollection;

final class FlowParticipantsReportResponseParticipants extends TypedCollection
{
    protected AddFlowParticipantResult $type;
}
