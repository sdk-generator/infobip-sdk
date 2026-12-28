<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InboundDlrChannel: string
{
    case APPLEMB = 'APPLE_MB';
    case INSTAGRAMDM = 'INSTAGRAM_DM';
    case KAKAO = 'KAKAO';
    case LINEON = 'LINE_ON';
    case MESSENGER = 'MESSENGER';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case TELEGRAM = 'TELEGRAM';
    case VIBERBM = 'VIBER_BM';
    case VIBERBOT = 'VIBER_BOT';
    case VOICE = 'VOICE';
    case WHATSAPP = 'WHATSAPP';
    case ZALO = 'ZALO';
}
