<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2.CallsInboundMessageContentType
 */
enum CallsInboundMessageContentTypeEnum: string
{
    case DTMFCODERESPONSE = 'DTMF_CODE_RESPONSE';
    case HANGUP = 'HANG_UP';
    case STARTCALL = 'START_CALL';
    case TEXT = 'TEXT';
}
