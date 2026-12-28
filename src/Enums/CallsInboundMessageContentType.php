<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallsInboundMessageContentType: string
{
    case DTMFCODERESPONSE = 'DTMF_CODE_RESPONSE';
    case HANGUP = 'HANG_UP';
    case STARTCALL = 'START_CALL';
    case TEXT = 'TEXT';
}
