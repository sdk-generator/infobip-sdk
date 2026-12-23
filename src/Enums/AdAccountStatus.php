<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AdAccountStatus: string
{
    case ACTIVE = 'ACTIVE';
    case ANYACTIVE = 'ANY_ACTIVE';
    case ANYCLOSED = 'ANY_CLOSED';
    case CLOSED = 'CLOSED';
    case DISABLED = 'DISABLED';
    case INGRACEPERIOD = 'IN_GRACE_PERIOD';
    case PENDINGCLOSURE = 'PENDING_CLOSURE';
    case PENDINGRISKREVIEW = 'PENDING_RISK_REVIEW';
    case PENDINGSETTLEMENT = 'PENDING_SETTLEMENT';
    case UNKNOWN = 'UNKNOWN';
    case UNSETTLED = 'UNSETTLED';
}
