<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InboundTypingStartedChannel: string
{
    case APPLEMB = 'APPLE_MB';
    case RCS = 'RCS';
}
