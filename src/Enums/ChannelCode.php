<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ChannelCode: string
{
    case APPLEMB = 'APPLE_MB';
    case EMAIL = 'EMAIL';
    case FACEBOOK = 'FACEBOOK';
    case INSTAGRAM = 'INSTAGRAM';
    case KAKAO = 'KAKAO';
    case LINE = 'LINE';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case TELEGRAM = 'TELEGRAM';
    case VIBER = 'VIBER';
    case VOICEVIDEO = 'VOICE_VIDEO';
    case WHATSAPP = 'WHATSAPP';
    case ZALO = 'ZALO';
}
