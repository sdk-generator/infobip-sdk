<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CriteriaType: string
{
    case APPLICATION = 'APPLICATION';
    case PHONE = 'PHONE';
    case SIP = 'SIP';
    case WEBRTC = 'WEBRTC';
    case WHATSAPP = 'WHATSAPP';
}
