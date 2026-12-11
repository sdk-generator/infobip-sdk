<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.CriteriaType
 */
enum CriteriaTypeEnum: string
{
    case APPLICATION = 'APPLICATION';
    case PHONE = 'PHONE';
    case SIP = 'SIP';
    case WEBRTC = 'WEBRTC';
    case WHATSAPP = 'WHATSAPP';
}
