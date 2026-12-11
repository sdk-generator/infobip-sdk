<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Indicates who ended the session.
 *
 * Used by:
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.EventPayloadSessionEndedRawPayload.EndedByType
 */
enum EndedByTypeEnum: string
{
    case SYSTEM = 'SYSTEM';
    case USER = 'USER';
}
