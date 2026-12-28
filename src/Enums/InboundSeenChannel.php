<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InboundSeenChannel: string
{
    case RCS = 'RCS';
    case VIBERBM = 'VIBER_BM';
    case VIBERBOT = 'VIBER_BOT';
    case WHATSAPP = 'WHATSAPP';
}
