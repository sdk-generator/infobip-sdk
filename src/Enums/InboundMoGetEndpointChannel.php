<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InboundMoGetEndpointChannel: string
{
    case APPLEMB = 'APPLE_MB';
    case MESSENGER = 'MESSENGER';
    case MMS = 'MMS';
    case SMS = 'SMS';
    case VIBERBM = 'VIBER_BM';
    case WHATSAPP = 'WHATSAPP';
}
