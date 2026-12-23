<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum OutboundTypingStartedEventChannel: string
{
    case APPLEMB = 'APPLE_MB';
    case RCS = 'RCS';
    case WHATSAPP = 'WHATSAPP';
}
