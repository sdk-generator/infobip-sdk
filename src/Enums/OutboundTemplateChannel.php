<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum OutboundTemplateChannel: string
{
    case APPLEMB = 'APPLE_MB';
    case KAKAOALIM = 'KAKAO_ALIM';
    case RCS = 'RCS';
    case VIBERBM = 'VIBER_BM';
    case WHATSAPP = 'WHATSAPP';
}
