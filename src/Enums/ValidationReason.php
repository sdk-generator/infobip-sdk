<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ValidationReason: string
{
    case INBOXFULL = 'INBOX_FULL';
    case TEMPREJECTION = 'TEMP_REJECTION';
    case THROTTLED = 'THROTTLED';
    case TIMEDOUT = 'TIMED_OUT';
    case UNABLETOCONNECT = 'UNABLE_TO_CONNECT';
    case UNEXPECTEDFAILURE = 'UNEXPECTED_FAILURE';
}
