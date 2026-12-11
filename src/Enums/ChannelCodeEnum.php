<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Specifies communication channels and/or services. This is a list of available channels/services and their codes:
 *
 * * `SMS` - SMS
 * * `EMAIL` - Email
 * * `FACEBOOK` - Facebook Messenger
 * * `INSTAGRAM` - Instagram Messaging
 * * `KAKAO` - Kakao
 * * `LINE` - Line
 * * `MMS` - MMS
 * * `RCS` - RCS
 * * `TELEGRAM` - Telegram
 * * `VIBER` - Viber
 * * `VOICE_VIDEO` - Voice and Video
 * * `WHATSAPP` - WhatsApp
 * * `ZALO` - Zalo
 * * `APPLE_MB` - Apple Messages for Business
 *
 * Used by:
 * - 99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2.ChannelCode
 */
enum ChannelCodeEnum: string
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
