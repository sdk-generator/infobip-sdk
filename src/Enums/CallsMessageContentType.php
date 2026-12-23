<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallsMessageContentType: string
{
    case DTMFCODEREQUEST = 'DTMF_CODE_REQUEST';
    case FILE = 'FILE';
    case HANGUP = 'HANG_UP';
    case TEXT = 'TEXT';
}
