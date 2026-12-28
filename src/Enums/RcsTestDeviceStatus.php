<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsTestDeviceStatus: string
{
    case APPROVED = 'APPROVED';
    case EXPIRED = 'EXPIRED';
    case FAILED = 'FAILED';
    case PENDING = 'PENDING';
    case UNSUPPORTED = 'UNSUPPORTED';
    case WAITINGFORTESTERACCEPTANCE = 'WAITING_FOR_TESTER_ACCEPTANCE';
}
