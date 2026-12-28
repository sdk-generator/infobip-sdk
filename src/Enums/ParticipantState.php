<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ParticipantState: string
{
    case JOINED = 'JOINED';
    case JOINING = 'JOINING';
    case LEFT = 'LEFT';
}
