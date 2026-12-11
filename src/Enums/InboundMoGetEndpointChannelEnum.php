<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.InboundMoGetEndpointChannel
 */
enum InboundMoGetEndpointChannelEnum: string
{
    case APPLEMB = 'APPLE_MB';
    case MESSENGER = 'MESSENGER';
    case MMS = 'MMS';
    case SMS = 'SMS';
    case VIBERBM = 'VIBER_BM';
    case WHATSAPP = 'WHATSAPP';
}
