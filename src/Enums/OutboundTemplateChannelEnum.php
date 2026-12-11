<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Messaging channel used for sending a template message.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.OutboundTemplateChannel
 */
enum OutboundTemplateChannelEnum: string
{
    case APPLEMB = 'APPLE_MB';
    case KAKAOALIM = 'KAKAO_ALIM';
    case RCS = 'RCS';
    case VIBERBM = 'VIBER_BM';
    case WHATSAPP = 'WHATSAPP';
}
