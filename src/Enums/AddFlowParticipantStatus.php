<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AddFlowParticipantStatus: string
{
    case ACCEPTED = 'ACCEPTED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
